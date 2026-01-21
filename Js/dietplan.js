function showAddDietPlanForm() {
    // Hide everything except the H1 and the form
    document.querySelector('.section2').style.display = 'none';
    document.querySelector('.section3').style.display = 'none';
    document.querySelector('.user-table').style.display = 'none';
    
    // Show the diet plan adding form
    document.getElementById('add-diet-plan-form').classList.remove('hidden');
}
document.getElementById('formsubmit').addEventListener('click', function(event) {
    
    document.getElementById('add-diet-plan-form').classList.add('hidden');

    // Show the other sections back
    document.querySelector('.section2').style.display = 'block';
    document.querySelector('.section3').style.display = 'block';
    document.querySelector('.user-table').style.display = 'block';
});

function showDayDetails(dayId, buttonElement) {
    // Hide all day details first
    const dayDetails = document.querySelectorAll('.meal-details');
    dayDetails.forEach(function(detail) {
        detail.style.display = 'none';
    });

    // Show the clicked day details
    document.getElementById(dayId + '-details').style.display = 'block';

    // Change active class on day buttons
    const dayButtons = document.querySelectorAll('.day-button');
    dayButtons.forEach(function(button) {
        button.classList.remove('active');
    });
    buttonElement.classList.add('active');
}
function showDetails(event) {
    event.preventDefault(); // Prevent form submission if it's a submit button

    // Hide the form
    document.getElementById('add-diet-plan-form').classList.add('hidden');

    // Show the other sections back
    document.querySelector('.section2').style.display = 'block';
    document.querySelector('.section3').style.display = 'block';
    document.querySelector('.user-table').style.display = 'block';
}
// Add event listener to the button in your form
document.getElementById('back-button').addEventListener('click', showDetails);