function closeIframe() {
    const modal = document.getElementById('myModal');
    const popupIframe = document.getElementById('popupIframe');
    modal.style.display = 'none';
    popupIframe.src = '';
    location.reload();
}
    document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('myModal');
    const opendietBtn = document.getElementById('opendietplan');
    const openModalBtn = document.getElementById('openModalBtn');
    const closeModalBtn = document.getElementsByClassName('close')[0];
    const popupIframe = document.getElementById('popupIframe');

    openModalBtn.onclick = function () {
        modal.style.display = 'block';
        popupIframe.src = './appointmentnew.php';
    }
    opendietBtn.onclick = function () {
        modal.style.display = 'block';
        popupIframe.src = './userdietplannew.php';
    }
    closeModalBtn.onclick = function () {
        modal.style.display = 'none';
        popupIframe.src = '';
    }

    window.onclick = function (event) {
        if (event.target === modal) {
            modal.style.display = 'none';
            popupIframe.src = '';
        }
    }



    const viewPlanButtons = document.querySelectorAll('.view-plan');
    viewPlanButtons.forEach(function(button) {
    button.addEventListener('click', function () {
        const planID = this.getAttribute('data-plan-id');
        modal.style.display = 'block';
        popupIframe.src = './userdietplanview.php?planID=' + planID;
    });
});

const deletePlanButtons = document.querySelectorAll('.delete-plan');
deletePlanButtons.forEach(function(button) {
    button.addEventListener('click', function () {
        const planID = this.getAttribute('data-plan-id');
        
        if (confirm('Are you sure you want to delete this plan?')) {
            window.location.href = './userdietplan.php?planID=' + planID + '&action=delete';
        }
    });
});

});