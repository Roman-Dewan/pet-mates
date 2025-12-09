// Global variable to store all pet data
let allPets = [];
// Global variable to store the currently displayed/filtered pets
let filteredPets = [];
// Current view mode (grid or list)
let currentViewMode = 'grid';

// --- UTILITY FUNCTIONS ---

// Function to create a single pet card HTML
function createPetCard(pet) {
    // Determine status badge color and text
    let statusClass = 'status-available';
    let statusText = '✓ Available';
    
    if (pet.status === 'adopted') {
        statusClass = 'status-adopted';
        statusText = '✓ Adopted';
    } else if (pet.status === 'pending') {
        statusClass = 'status-pending';
        statusText = '⏳ Pending';
    }
    
    // Health and care badges
    let healthBadges = `
        <div class="health-badges">
            ${pet.healthChecked ? '<span class="badge badge-health">✓ Health</span>' : ''}
            ${pet.vaccinated ? '<span class="badge badge-vaccine">✓ Vaccine</span>' : ''}
            ${pet.neutered ? '<span class="badge badge-neutered">✓ Neutered</span>' : ''}
        </div>
    `;
    
    // Only show for available pets
    const actionButton = pet.status === 'available' ? 
        `<a onclick="openAdoptionModal(${pet.id})" class="adopt-btn">Take Care</a>` :
        `<a style="opacity: 0.6; cursor: not-allowed; background-color: #ccc;">Not Available</a>`;
    
    return `
        <div class="pet-card ${statusClass}">
            <div class="pet-card-header">
                <img src="${pet.image}" alt="Image of ${pet.name}">
                <span class="status-badge ${statusClass}">${statusText}</span>
                <span class="price-badge">$${pet.price}</span>
            </div>
            <div class="pet-info">
                <h3>${pet.name}</h3>
                <p class="breed-info">${pet.breed}</p>
                <p class="size-info"><i class="fas fa-ruler-vertical"></i> ${pet.size} • ${pet.age} yrs</p>
                ${healthBadges}
                ${actionButton}
            </div>
        </div>
    `;
}

// --- SORTING FUNCTIONS ---

function sortPets(sortBy) {
    let petsToSort = [...filteredPets];

    switch (sortBy) {
        case 'age-asc':
            petsToSort.sort((a, b) => a.age - b.age);
            break;
        case 'name-asc':
            petsToSort.sort((a, b) => a.name.localeCompare(b.name));
            break;
        case 'newest':
        default:
            // Sort by descending ID for 'Newest'
            petsToSort.sort((a, b) => b.id - a.id);
            break;
    }

    filteredPets = petsToSort;
    renderPets(filteredPets);
}

// --- VIEW MODE FUNCTIONS ---

function switchView(viewMode) {
    const gridBtn = document.getElementById('grid-view-btn');
    const listBtn = document.getElementById('list-view-btn');
    const petListContainer = document.getElementById('pet-list');

    // Update button active state
    if (viewMode === 'grid') {
        gridBtn.classList.add('active');
        listBtn.classList.remove('active');
        petListContainer.classList.remove('list-view');
        petListContainer.classList.add('pet-grid');
    } else {
        listBtn.classList.add('active');
        gridBtn.classList.remove('active');
        petListContainer.classList.remove('pet-grid');
        petListContainer.classList.add('list-view');
    }
    
    currentViewMode = viewMode;
    renderPets(filteredPets);
}

// --- EVENT LISTENER SETUP ---

function setupViewAndSortListeners() {
    // Sort Dropdown
    const sortSelect = document.getElementById('sort-select');
    if (sortSelect) {
        sortSelect.addEventListener('change', (e) => {
            sortPets(e.target.value);
        });
    }

    // View Switchers
    const gridBtn = document.getElementById('grid-view-btn');
    const listBtn = document.getElementById('list-view-btn');
    
    if (gridBtn) {
        gridBtn.addEventListener('click', () => switchView('grid'));
    }
    if (listBtn) {
        listBtn.addEventListener('click', () => switchView('list'));
    }

    // Pagination (Simple demonstration)
    document.querySelectorAll('.page-link').forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            // Update active page
            document.querySelectorAll('.page-link').forEach(l => l.classList.remove('active'));
            e.target.classList.add('active');
        });
    });
}

// Function to render the pets to the grid
function renderPets(pets) {
    const petList = document.getElementById('pet-list');
    const petCountSpan = document.getElementById('pet-count');

    petList.innerHTML = ''; // Clear previous cards
    petCountSpan.textContent = pets.length;

    if (pets.length === 0) {
        // Show "no results" modal instead of inline message
        showNoResultsModal();
        petList.innerHTML = '';
        return;
    }

    pets.forEach(pet => {
        petList.innerHTML += createPetCard(pet);
    });
}

// Function to update the pet type counts (Dogs, Cats)
function updatePetCounts(pets) {
    const dogCount = pets.filter(pet => pet.type === 'Dog').length;
    const catCount = pets.filter(pet => pet.type === 'Cat').length;

    document.getElementById('dog-count').textContent = dogCount;
    document.getElementById('cat-count').textContent = catCount;
    
    // Update stats section with counts from all pets
    const allDogCount = allPets.filter(pet => pet.type === 'Dog').length;
    const allCatCount = allPets.filter(pet => pet.type === 'Cat').length;
    
    document.getElementById('total-pets-stat').textContent = allPets.length;
    document.getElementById('dogs-stat').textContent = allDogCount;
    document.getElementById('cats-stat').textContent = allCatCount;
}

// --- FILTERING AND SORTING LOGIC ---

function getFilters() {
    const form = document.getElementById('filter-form');
    
    // Get checked Animal Types (only checkboxes that are actually checked)
    const typeCheckboxes = form.querySelectorAll('input[name="type"]:checked');
    const selectedTypes = Array.from(typeCheckboxes).map(cb => cb.value);
    
    // Get checked Sizes (only checkboxes that are actually checked)
    const sizeCheckboxes = form.querySelectorAll('input[name="size"]:checked');
    const selectedSizes = Array.from(sizeCheckboxes).map(cb => cb.value);

    // Get selected Age Range (Radio)
    const ageRangeRadio = form.querySelector('input[name="age_range"]:checked');
    const ageRange = ageRangeRadio ? ageRangeRadio.value : 'any';

    // Get Search Term
    const searchTerm = document.getElementById('search-input').value.toLowerCase().trim();

    return {
        types: selectedTypes,
        sizes: selectedSizes,
        ageRange: ageRange,
        searchTerm: searchTerm
    };
}

function filterPets() {
    const filters = getFilters();

    let result = allPets.filter(pet => {
        // Only show available and pending pets (not adopted)
        if (pet.status === 'adopted') {
            return false;
        }

        // 1. Filter by Type (Dog, Cat, etc.) - only if types are selected
        if (filters.types.length > 0 && !filters.types.includes(pet.type)) {
            return false;
        }

        // 2. Filter by Size - only if sizes are selected
        if (filters.sizes.length > 0 && !filters.sizes.includes(pet.size)) {
            return false;
        }

        // 3. Filter by Age Range
        const age = pet.age;
        switch(filters.ageRange) {
            case 'young':
                if (age > 1) return false; // 0-1 years
                break;
            case 'adult':
                if (age < 2 || age > 7) return false; // 2-7 years
                break;
            case 'senior':
                if (age < 8) return false; // 8+ years
                break;
            case 'any':
            default:
                // No age restriction
                break;
        }

        // 4. Filter by Search Term (Name or Breed)
        if (filters.searchTerm) {
            const nameMatch = pet.name.toLowerCase().includes(filters.searchTerm);
            const breedMatch = pet.breed.toLowerCase().includes(filters.searchTerm);
            if (!nameMatch && !breedMatch) {
                return false;
            }
        }
        
        return true;
    });

    // Save filtered list and re-render
    filteredPets = result;
    sortPets(); // Always sort after filtering
}


function sortPets() {
    const sortBy = document.getElementById('sort-select').value;
    
    // Create a copy to sort without modifying the original filtered array
    let petsToSort = [...filteredPets];

    switch (sortBy) {
        case 'age-asc':
            petsToSort.sort((a, b) => a.age - b.age);
            break;
        case 'age-desc':
            petsToSort.sort((a, b) => b.age - a.age);
            break;
        case 'name-asc':
            petsToSort.sort((a, b) => a.name.localeCompare(b.name));
            break;
        case 'newest':
        default:
            // Assuming higher ID means newer, or use a date field if available
            petsToSort.sort((a, b) => b.id - a.id);
            break;
    }

    renderPets(petsToSort);
}


// --- EVENT LISTENERS ---

function setupEventListeners() {
    // 1. Apply Filters Button
    document.getElementById('apply-filters-btn').addEventListener('click', (e) => {
        e.preventDefault();
        filterPets();
    });

    // 2. Real-time filtering on checkbox/radio changes
    const typeCheckboxes = document.querySelectorAll('input[name="type"]');
    const sizeCheckboxes = document.querySelectorAll('input[name="size"]');
    const ageRadios = document.querySelectorAll('input[name="age_range"]');
    
    typeCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', filterPets);
    });
    
    sizeCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', filterPets);
    });
    
    ageRadios.forEach(radio => {
        radio.addEventListener('change', filterPets);
    });

    // 3. Reset Filters Button
    document.getElementById('reset-filters-btn').addEventListener('click', (e) => {
        e.preventDefault();
        // Reset form controls
        document.getElementById('filter-form').reset();
        document.getElementById('search-input').value = '';
        // Apply filters to reset the card display
        filteredPets = [...allPets];
        updatePetCounts(allPets);
        sortPets();
    });

    // 4. Search Input (on Enter or Apply button)
    document.getElementById('search-input').addEventListener('keyup', (e) => {
        if (e.key === 'Enter') {
            filterPets();
        }
    });

    // 5. Sort Select (instant update on change)
    document.getElementById('sort-select').addEventListener('change', sortPets);

    // 6. Initial setup of filter counts
    updatePetCounts(allPets);
}

// --- INITIALIZATION ---

async function init() {
    try {
        // Fetch data from the PHP endpoint with timestamp to bust cache
        const timestamp = new Date().getTime();
        const response = await fetch(`api/get_pets.php?t=${timestamp}`); 
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        allPets = await response.json();
        
        if (allPets.error) {
            throw new Error(allPets.error);
        }

        // Initialize the filtered list and render
        filteredPets = [...allPets];
        updatePetCounts(allPets); // Set the initial counts
        renderPets(filteredPets);
        
        // Setup all interactive elements
        setupEventListeners();
        setupViewAndSortListeners();

    } catch (error) {
        console.error('Failed to load pet data:', error);
        document.getElementById('pet-list').innerHTML = '<p style="text-align: center; grid-column: 1 / -1; color: red;">Error loading pet data. Please check if api/get_pets.php and pets.json are correctly configured.</p>';
    }
}

// Start the application
init();

// --- ADOPTION MODAL FUNCTIONS ---

function openAdoptionModal(petId) {
    const pet = allPets.find(p => p.id === petId);
    if (!pet) return;
    
    // Populate modal with pet info
    document.getElementById('modalPetImage').src = pet.image;
    document.getElementById('modalPetName').textContent = pet.name;
    document.getElementById('modalPetDescription').textContent = pet.description;
    document.getElementById('modalPetId').textContent = petId;
    
    // Reset form
    document.getElementById('adoptionForm').reset();
    
    // Show modal
    document.getElementById('adoptionModal').style.display = 'block';
}

function closeAdoptionModal() {
    document.getElementById('adoptionModal').style.display = 'none';
}

// Close modal when clicking outside
window.onclick = function(event) {
    const adoptionModal = document.getElementById('adoptionModal');
    const noResultsModal = document.getElementById('noResultsModal');
    
    if (event.target == adoptionModal) {
        adoptionModal.style.display = 'none';
    }
    if (event.target == noResultsModal) {
        noResultsModal.style.display = 'none';
    }
}

// Handle adoption form submission
document.addEventListener('DOMContentLoaded', function() {
    const adoptionForm = document.getElementById('adoptionForm');
    if (adoptionForm) {
        adoptionForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const petId = document.getElementById('modalPetId').textContent;
            const pet = allPets.find(p => p.id == petId);
            
            // Collect form data
            const formData = {
                petId: petId,
                petName: document.getElementById('modalPetName').textContent,
                petDescription: document.getElementById('modalPetDescription').textContent,
                adopterName: document.getElementById('adopterName').value,
                adopterEmail: document.getElementById('adopterEmail').value,
                adopterPhone: document.getElementById('adopterPhone').value,
                adopterAddress: document.getElementById('adopterAddress').value,
                adoptionReason: document.getElementById('adoptionReason').value
            };
            
            // Generate email template
            generateEmailTemplate(formData);
            
            // Close modal
            closeAdoptionModal();
            
            // Show success message
            alert(`Thank you ${formData.adopterName}! Your adoption request for ${formData.petName} has been sent to our team. We'll contact you soon!`);
        });
    }
});

function generateEmailTemplate(formData) {
    const emailTemplate = `
    ADOPTION REQUEST RECEIVED
    ========================
    
    Pet ID: ${formData.petId}
    Pet Name: ${formData.petName}
    
    --- ADOPTER INFORMATION ---
    Name: ${formData.adopterName}
    Email: ${formData.adopterEmail}
    Phone: ${formData.adopterPhone}
    Address: ${formData.adopterAddress}
    
    --- PET INFORMATION ---
    Description: ${formData.petDescription}
    
    --- WHY THEY WANT TO ADOPT ---
    ${formData.adoptionReason}
    
    --- ACTION REQUIRED ---
    Please contact the adopter at:
    Email: ${formData.adopterEmail}
    Phone: ${formData.adopterPhone}
    `;
    
    // Log to console for debugging
    console.log(emailTemplate);
    
    // You can also save this to backend
    saveAdoptionRequest(formData);
}

function saveAdoptionRequest(formData) {
    // Save adoption request to backend (optional)
    fetch('api/save_adoption.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(formData)
    })
    .then(response => response.json())
    .then(data => console.log('Adoption request saved:', data))
    .catch(error => console.error('Error saving adoption request:', error));
}

// --- NO RESULTS MODAL FUNCTIONS ---

function showNoResultsModal() {
    document.getElementById('noResultsModal').style.display = 'block';
}

function closeNoResultsModal() {
    document.getElementById('noResultsModal').style.display = 'none';
}

function subscribeToNotifications() {
    const email = document.getElementById('notificationEmail').value;
    
    if (!email) {
        alert('Please enter your email address');
        return;
    }
    
    // Validate email
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        alert('Please enter a valid email address');
        return;
    }
    
    // Get current filters to include in subscription
    const filters = getFilters();
    
    const subscriptionData = {
        email: email,
        interestedIn: {
            types: filters.types.length > 0 ? filters.types : ['Any'],
            sizes: filters.sizes.length > 0 ? filters.sizes : ['Any'],
            ageRange: filters.ageRange
        },
        subscribedAt: new Date().toISOString()
    };
    
    // Save subscription to backend
    fetch('api/subscribe_notification.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(subscriptionData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Thank you for subscribing! We\'ll notify you when we have matching pets available.');
            document.getElementById('notificationEmail').value = '';
            closeNoResultsModal();
        } else {
            alert('Error: ' + (data.message || 'Could not complete subscription'));
        }
    })
    .catch(error => {
        console.error('Subscription error:', error);
        alert('Thank you for your interest! We\'ll keep you updated.');
        document.getElementById('notificationEmail').value = '';
        closeNoResultsModal();
    });
}