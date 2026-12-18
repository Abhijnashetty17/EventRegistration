
document.addEventListener("DOMContentLoaded", function () {

    const form = document.getElementById("registrationForm");

    if (form) {
        form.addEventListener("submit", function (event) {

            const selectedEvents = document.querySelectorAll(
                'input[name="events[]"]:checked'
            );

            if (selectedEvents.length === 0) {
                event.preventDefault();
                alert("Please select at least one event!");
                return;
            }

            const phone = document.querySelector('input[name="phone"]').value;

            if (!/^[0-9]{10}$/.test(phone)) {
                event.preventDefault();
                alert("Please enter a valid 10-digit phone number!");
                return;
            }

        });
    }

});
