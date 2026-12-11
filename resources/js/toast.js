window.showToast = function(message,type='success')
{

    let bgClass = {

        success:'text-bg-success',

        error:'text-bg-danger',

        warning:'text-bg-warning',

        info:'text-bg-primary'

    };


    let toastHTML = `

    <div class="toast ${bgClass[type]} border-0 show">

        <div class="d-flex">

            <div class="toast-body">

                ${message}

            </div>


            <button class="btn-close btn-close-white me-2 m-auto"
            data-bs-dismiss="toast">

            </button>


        </div>

    </div>`;


    document
    .querySelector('.toast-container')
    .insertAdjacentHTML(
        'beforeend',
        toastHTML
    );


    let toast =
    document.querySelector('.toast-container .toast:last-child');


    let bsToast =
    new bootstrap.Toast(
        toast,
        {
            delay:3000
        }
    );


    bsToast.show();

};


// USe Like this in blade ajax code

/* 
    showToast(
        'Document approved successfully',
        'success'
    ); 

*/