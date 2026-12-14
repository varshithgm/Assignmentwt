$(document).ready(function () {
    const form = document.getElementById('registration-form');

    // Allow digits only in the phone-number field.
    $('#phone').on('input', function () {
        this.value = this.value.replace(/\\D/g, '').slice(0, 10);
    });

    // Show the current address character count.
    $('#address').on('input', function () {
        $('#address-count').text(this.value.length);
    });

    // Validate the form and display a confirmation page.
    $('#registration-form').on('submit', function (event) {
        event.preventDefault();

        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        if (!window.confirm('Do you want to submit the registration form?')) {
            return;
        }

        const values = {
            'result-full-name': $('#full_name').val().trim(),
            'result-usn': $('#usn').val().trim(),
            'result-email': $('#email').val().trim(),
            'result-phone': $('#phone').val().trim(),
            'result-dob': $('#dob').val(),
            'result-course': $('#course').val(),
            'result-gender': $('input[name="gender"]:checked').val(),
            'result-address': $('#address').val().trim()
        };

        // .text() displays user input as text and prevents it from being treated as HTML.
        Object.keys(values).forEach(function (id) {
            $('#' + id).text(values[id]);
        });

        $('#form-panel').prop('hidden', true);
        $('#confirmation-panel').prop('hidden', false);
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    // Return to the form so the applicant can make changes.
    $('#edit-button').on('click', function () {
        $('#confirmation-panel').prop('hidden', true);
        $('#form-panel').prop('hidden', false);
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    // Reset the address character counter when the form is cleared.
    $('#registration-form').on('reset', function () {
        window.setTimeout(function () {
            $('#address-count').text('0');
        }, 0);
    });
});
