import Alpine from 'alpinejs';
import Swal from 'sweetalert2';
import 'sweetalert2/dist/sweetalert2.min.css';

window.Alpine = Alpine;

Alpine.start();

const demoCredentials = document.getElementById('demo-credentials');

if (demoCredentials) {
    const username = demoCredentials.dataset.username ?? '';
    const password = demoCredentials.dataset.password ?? '';

    const escapeHtml = (value) => value.replace(/[&<>"']/g, (character) => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;',
    })[character]);

    const copyPassword = async () => {
        if (!navigator.clipboard?.writeText) {
            return false;
        }

        await navigator.clipboard.writeText(password);

        return true;
    };

    Swal.fire({
        title: 'Akun Demo',
        html: `
            <div style="text-align:left;font-size:14px;line-height:1.9;color:#313131">
                <p style="margin:0 0 8px">Gunakan akun demo berikut untuk masuk:</p>
                <p style="margin:0"><strong>Username:</strong> <code>${escapeHtml(username)}</code></p>
                <p style="margin:0"><strong>Password:</strong> <code>${escapeHtml(password)}</code></p>
            </div>
        `,
        showCancelButton: true,
        confirmButtonText: 'Salin Kata Sandi',
        cancelButtonText: 'Tutup',
        confirmButtonColor: '#C22C29',
        cancelButtonColor: '#70829A',
        focusConfirm: false,
    }).then(async (result) => {
        if (!result.isConfirmed) {
            return;
        }

        try {
            const copied = await copyPassword();

            if (!copied) {
                throw new Error('clipboard-unavailable');
            }

            await Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: 'Kata sandi tersalin',
                showConfirmButton: false,
                timer: 1600,
                timerProgressBar: true,
            });
        } catch (error) {
            await Swal.fire({
                icon: 'info',
                title: 'Salin manual',
                html: `Password: <code>${escapeHtml(password)}</code>`,
                confirmButtonColor: '#C22C29',
            });
        }
    });
}