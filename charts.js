// Chart initialization helper 
 
function initCompletionChart(data) { 
    const ctx = document.getElementById('completionChart'); 
    if (!ctx) return; 
    new Chart(ctx, { type: 'doughnut', data: data, options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } } }); 
} 
function initActivityChart(data) { 
    const ctx = document.getElementById('activityChart'); 
    if (!ctx) return; 
    new Chart(ctx, { type: 'line', data: data, options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true } } } }); 
} 
document.addEventListener('DOMContentLoaded', function() { 
    if (typeof completionData !== 'undefined') initCompletionChart(completionData); 
    if (typeof activityData !== 'undefined') initActivityChart(activityData); 
}); 
