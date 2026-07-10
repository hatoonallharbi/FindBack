document.getElementById('loginForm').addEventListener('submit', (e) => {
    const email = e.target.email.value.trim();
    const password = e.target.password.value;
    
    if (!email || !password) {
        e.preventDefault();
        showAlert('Please fill all fields', 'error');
        return false;
    }
    
    if (!/\S+@\S+\.\S+/.test(email)) {
        e.preventDefault();
        showAlert('Invalid email format', 'error');
        return false;
    }
    
    return true;
});

