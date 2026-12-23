document.querySelector('[data-show-password]')?.addEventListener('change', (event) => {
    document.querySelectorAll('input[name^="password"]').forEach((input) => {
        input.type = event.target.checked ? 'text' : 'password';
    });
});

const confirmation = document.getElementById('password_confirmation');
confirmation?.form.addEventListener('input', () => {
    const matches = confirmation.value === document.getElementById('password').value;
    confirmation.setCustomValidity(matches ? '' : 'Passwords do not match.');
});
