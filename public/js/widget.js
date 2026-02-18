document.addEventListener('DOMContentLoaded', function () {

    document.getElementById('ticketForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const form = e.target;
        const data = new FormData(form);
        const alert = document.getElementById('alert');
        const button = form.querySelector('button[type="submit"]');
        button.disabled = true;
        button.textContent = 'Sending...';

        try {
            const response = await fetch('/api/tickets', {
                method: 'POST',
                body: data
            });

            const result = await response.json();

            if (response.ok) {
                alert.className = 'alert alert-success';
                alert.textContent = 'Ticket successfully sent!';
                form.reset();
            } else {
                alert.className = 'alert alert-danger';

                if (result.message) {
                    alert.textContent = result.message;
                } else {
                    alert.textContent = 'An error occurred';
                }
            }

            alert.classList.remove('d-none');
        } catch (err) {
            alert.className = 'alert alert-danger';
            alert.textContent = 'Network error';
            alert.classList.remove('d-none');
        } finally {
            button.disabled = false;
            button.textContent = 'Send';
            alert.classList.remove('d-none');
        }
    });

});
