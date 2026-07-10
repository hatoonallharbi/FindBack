document.getElementById('reportForm').addEventListener('submit', (e) => {
    const itemName = e.target.item_name.value.trim();
    const category = e.target.category_id.value;
    const date = e.target.date_reported.value;
    
    if (!itemName || !category || !date) {
        e.preventDefault();
        showAlert('Please fill all required fields', 'error');
        return false;
    }
    
    const fileInput = e.target.image;
    if (fileInput.files.length > 0) {
        const file = fileInput.files[0];
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
        const maxSize = 5000000;
        
        if (!allowedTypes.includes(file.type)) {
            e.preventDefault();
            showAlert('Only JPEG and PNG images are allowed', 'error');
            return false;
        }
        
        if (file.size > maxSize) {
            e.preventDefault();
            showAlert('Image size must be less than 5MB', 'error');
            return false;
        }
    }
    
    return true;
});

// Enhanced file input: show filename and drag-over states
(() => {
	const fileInput = document.getElementById('image');
	const drop = document.getElementById('imageDrop');
	const nameEl = document.getElementById('imageName');
	if (!fileInput || !drop) return;

	const setName = (file) => {
		if (!nameEl) return;
		nameEl.textContent = file ? `${file.name} (${Math.round(file.size/1024)} KB)` : '';
	};

	fileInput.addEventListener('change', () => {
		const file = fileInput.files && fileInput.files[0];
		setName(file || null);
	});

	['dragenter', 'dragover'].forEach(evt => {
		drop.addEventListener(evt, (e) => {
			e.preventDefault();
			e.stopPropagation();
			drop.classList.add('drag-over');
		});
	});

	['dragleave', 'dragend', 'drop'].forEach(evt => {
		drop.addEventListener(evt, (e) => {
			e.preventDefault();
			e.stopPropagation();
			drop.classList.remove('drag-over');
		});
	});

	drop.addEventListener('drop', (e) => {
		const dt = e.dataTransfer;
		if (dt && dt.files && dt.files[0]) {
			fileInput.files = dt.files;
			setName(dt.files[0]);
		}
	});
})();

