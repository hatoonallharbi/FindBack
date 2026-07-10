document.addEventListener('DOMContentLoaded', () => {
    const searchForm = document.querySelector('.search-form');
    if (searchForm) {
        searchForm.addEventListener('submit', (e) => {
            const searchTerm = e.target.q.value.trim();
            const category = e.target.category.value;
            const type = e.target.type.value;
            
            if (!searchTerm && !category && !type) {
                e.preventDefault();
                showAlert('Please enter at least one search criteria', 'error');
                return false;
            }
        });
    }
});

