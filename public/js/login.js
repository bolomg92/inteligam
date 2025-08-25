document.getElementById('loginForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const form = e.target;
    const usuario = form.usuario.value.trim();
    const password = form.password.value.trim();

    if (usuario.length < 3) {
        alert('Usuario mínimo 3 caracteres');
        form.usuario.focus();
        return;
    }
    if (password.length < 6) {
        alert('Contraseña mínimo 6 caracteres');
        form.password.focus();
        return;
    }

    const formData = new FormData(form);

    try {
        const res = await fetch('login.php', {
            method: 'POST',
            body: formData
        });
        const data = await res.json();

        if (data.success) {
            sessionStorage.setItem('rol', data.rol);
            sessionStorage.setItem('usuario', data.usuario);
            window.location.href = data.redirect;
        } else {
            alert(data.message);
        }
    } catch (err) {
        alert('Error de conexión al servidor');
    }
});
