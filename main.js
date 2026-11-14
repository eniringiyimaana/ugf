// UGF eLearning System - Main JavaScript File 
  
document.addEventListener('DOMContentLoaded', function() {  
    const alerts = document.querySelectorAll('[class*="border-l-4"]');  
    alerts.forEach(alert => {  
        setTimeout(() => { alert.style.opacity = '0'; setTimeout(() => alert.remove(), 500); }, 5000);  
    });  
    document.querySelectorAll('table tbody tr').forEach(row => { row.classList.add('hover:bg-gray-50', 'transition'); });  
});  
function confirmDelete(message, callback) {  
    Swal.fire({ title: 'Are you sure?', text: message, icon: 'warning', showCancelButton: true, confirmButtonColor: '#dc2626', cancelButtonColor: '#6b7280', confirmButtonText: 'Yes, delete it!' }).then((result) => { if (result.isConfirmed && callback) callback(); });  
}  
function showToast(message, type) { Swal.fire({ toast: true, position: 'top-end', icon: type, title: message, showConfirmButton: false, timer: 3000, timerProgressBar: true }); }  
