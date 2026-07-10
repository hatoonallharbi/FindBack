document.getElementById('registerForm').addEventListener('submit', (e) => {
    const fullName = e.target.full_name.value.trim();
    const email = e.target.email.value.trim();
    const password = e.target.password.value;
    const confirmPassword = e.target.confirm_password.value;
    
    if (!fullName || !email || !password || !confirmPassword) {
        e.preventDefault();
        showAlert('Please fill all required fields', 'error');
        return false;
    }
    
    if (!/\S+@\S+\.\S+/.test(email)) {
        e.preventDefault();
        showAlert('Invalid email format', 'error');
        return false;
    }
    
    if (password.length < 6) {
        e.preventDefault();
        showAlert('Password must be at least 6 characters', 'error');
        return false;
    }
    
    if (password !== confirmPassword) {
        e.preventDefault();
        showAlert('Passwords do not match', 'error');
        return false;
    }
    
    return true;
});

