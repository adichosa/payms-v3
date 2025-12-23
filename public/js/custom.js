
// $(document).ready(function() {
//     // When a nav-link is clicked
//     $('.nav-link').on('click', function() {
//         console.log('clicked ******');
//         // Remove 'active' class from all nav-links
//         $('.nav-link').removeClass('active');

//         // Add 'active' class to the clicked link
//         $(this).addClass('active');
//     });
// });

function toMoney(amount){
    let formatted = amount.toLocaleString('en-PH', {
        style: 'currency',
        currency: 'PHP'
    });

    return formatted;
}

function toNumber(num){
    return num.replace(/[^0-9.-]/g, '');
}