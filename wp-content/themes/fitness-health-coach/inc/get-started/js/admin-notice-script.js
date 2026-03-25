

// Creta Testimonial Showcase plugin activation
document.addEventListener('DOMContentLoaded', function () {
    const fitness_health_coach_button = document.getElementById('install-activate-button');

    if (!fitness_health_coach_button) return;

    fitness_health_coach_button.addEventListener('click', function (e) {
        e.preventDefault();

        const fitness_health_coach_redirectUrl = fitness_health_coach_button.getAttribute('data-redirect');

        // Step 1: Check if plugin is already active
        const fitness_health_coach_checkData = new FormData();
        fitness_health_coach_checkData.append('action', 'check_creta_testimonial_activation');

        fetch(installcretatestimonialData.ajaxurl, {
            method: 'POST',
            body: fitness_health_coach_checkData,
        })
        .then(res => res.json())
        .then(res => {
            if (res.success && res.data.active) {
                // Plugin is already active → just redirect
                window.location.href = fitness_health_coach_redirectUrl;
            } else {
                // Not active → proceed with install + activate
                fitness_health_coach_button.textContent = 'Nevigate Getstart';

                const fitness_health_coach_installData = new FormData();
                fitness_health_coach_installData.append('action', 'install_and_activate_creta_testimonial_plugin');
                fitness_health_coach_installData.append('_ajax_nonce', installcretatestimonialData.nonce);

                fetch(installcretatestimonialData.ajaxurl, {
                    method: 'POST',
                    body: fitness_health_coach_installData,
                })
                .then(res => res.json())
                .then(res => {
                    if (res.success) {
                        window.location.href = fitness_health_coach_redirectUrl;
                    } else {
                        alert('Activation error: ' + (res.data?.message || 'Unknown error'));
                        fitness_health_coach_button.textContent = 'Try Again';
                    }
                })
                .catch(error => {
                    alert('Request failed: ' + error.message);
                    fitness_health_coach_button.textContent = 'Try Again';
                });
            }
        })
        .catch(error => {
            alert('Check request failed: ' + error.message);
        });
    });
});
