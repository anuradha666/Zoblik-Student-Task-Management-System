document.addEventListener('DOMContentLoaded', function () {
    var studentForm = document.getElementById('studentForm');
    if (studentForm) {
        studentForm.addEventListener('submit', function (event) {
            var nameInput = document.getElementById('name');
            var emailInput = document.getElementById('email');
            var hasError = false;

            resetField(nameInput);
            resetField(emailInput);

            if (!nameInput.value.trim()) {
                setError(nameInput, 'Name must not be empty.');
                hasError = true;
            }

            if (!isValidEmail(emailInput.value.trim())) {
                setError(emailInput, 'Please enter a valid email.');
                hasError = true;
            }

            if (hasError) {
                event.preventDefault();
            }
        });
    }

    var taskForm = document.getElementById('taskForm');
    if (taskForm) {
        taskForm.addEventListener('submit', function (event) {
            var titleInput = document.getElementById('title');
            var dueDateInput = document.getElementById('due_date');
            var hasError = false;

            resetField(titleInput);
            resetField(dueDateInput);

            if (titleInput.value.trim().length < 5) {
                setError(titleInput, 'Task title must be at least 5 characters.');
                hasError = true;
            }

            if (!dueDateInput.value) {
                setError(dueDateInput, 'Due date is required.');
                hasError = true;
            } else {
                var selectedDate = new Date(dueDateInput.value + 'T00:00:00');
                var today = new Date();
                today.setHours(0, 0, 0, 0);
                if (selectedDate < today) {
                    setError(dueDateInput, 'Due date cannot be in the past.');
                    hasError = true;
                }
            }

            if (hasError) {
                event.preventDefault();
            }
        });
    }

    var deleteLinks = document.querySelectorAll('.js-confirm-delete');
    deleteLinks.forEach(function (link) {
        link.addEventListener('click', function (event) {
            if (!window.confirm('Are you sure you want to delete this item?')) {
                event.preventDefault();
            }
        });
    });
});

function isValidEmail(email) {
    var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

function resetField(input) {
    if (!input) {
        return;
    }
    input.classList.remove('is-invalid');
    var feedback = input.parentElement.querySelector('.invalid-feedback.client-feedback');
    if (feedback) {
        feedback.remove();
    }
}

function setError(input, message) {
    if (!input) {
        return;
    }
    input.classList.add('is-invalid');
    var feedback = document.createElement('div');
    feedback.className = 'invalid-feedback client-feedback';
    feedback.textContent = message;
    input.parentElement.appendChild(feedback);
}
