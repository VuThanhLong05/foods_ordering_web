export function profileDetail(){
    const editProfileBtn = document.getElementById('editProfile');
    const editProfileForm = document.getElementById('editProfileForm');
    const backDrop = document.querySelector('.back-drop');
    const formCloseBtn = document.querySelector('.edit-form-close');

    editProfileBtn?.addEventListener('click', function () {

        editProfileForm.hidden = false;
        backDrop.style.display = 'block';
    });
    backDrop?.addEventListener('click', function () {
        editProfileForm.hidden = true;
        backDrop.style.display = 'none';
    });
    formCloseBtn?.addEventListener('click', function () {
        editProfileForm.hidden = true;
        backDrop.style.display = 'none';
    });

}