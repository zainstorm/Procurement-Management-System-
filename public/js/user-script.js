// Filter Tabs Functionality
document.addEventListener('DOMContentLoaded', function() {
    const tabButtons = document.querySelectorAll('.tab-btn, .filter-tab');
    const prCards = document.querySelectorAll('.pr-card');

    tabButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            // Remove active class from all tabs
            tabButtons.forEach(btn => btn.classList.remove('active'));
            // Add active class to clicked tab
            this.classList.add('active');

            const filter = this.getAttribute('data-filter');

            // Filter PR cards
            prCards.forEach(card => {
                if (filter === 'all') {
                    card.style.display = 'block';
                } else {
                    const status = card.getAttribute('data-status');
                    if (status === filter) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                }
            });
        });
    });
});

// Create PR Form Validation
const createPRForm = document.getElementById('createPRForm');
if (createPRForm) {
    createPRForm.addEventListener('submit', function(e) {
        // Get form values
        const procurementType = document.getElementById('procurementType').value;
        const description = document.getElementById('description').value.trim();

        // Reset errors
        document.getElementById('typeError').classList.remove('show');
        document.getElementById('descriptionError').classList.remove('show');

        let isValid = true;

        // Validate procurement type
        if (!procurementType) {
            document.getElementById('typeError').textContent = 'Please select a procurement type';
            document.getElementById('typeError').classList.add('show');
            isValid = false;
        }

        // Validate description
        if (!description) {
            document.getElementById('descriptionError').textContent = 'Please enter a description';
            document.getElementById('descriptionError').classList.add('show');
            isValid = false;
        } else if (description.length < 10) {
            document.getElementById('descriptionError').textContent = 'Description must be at least 10 characters';
            document.getElementById('descriptionError').classList.add('show');
            isValid = false;
        }

        if (!isValid) {
            e.preventDefault();
        }
    });
}

// Mark as Received Function
function markAsReceived(prId) {
    if (confirm('Have you received the items for this procurement request?')) {
        // This will be handled by the form submission
        return true;
    }
    return false;
}

// Logout Function
const logoutButtons = document.querySelectorAll('.btn-logout');
logoutButtons.forEach(button => {
    button.addEventListener('click', function(e) {
        if (confirm('Are you sure you want to logout?')) {
            // This will be handled by the logout route
            return true;
        }
        e.preventDefault();
    });
});
