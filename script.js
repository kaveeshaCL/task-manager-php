// Confirm before deleting a task
function confirmDelete() {
    return confirm("Are you sure you want to delete this task?");
}

// Animate task items on page load
document.addEventListener('DOMContentLoaded', () => {
    const taskItems = document.querySelectorAll('.task-item');

    // Staggered entrance animation for each task item
    taskItems.forEach((item, index) => {
        setTimeout(() => {
            item.style.transition = 'all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275)';
            item.style.opacity = '1';
            item.style.transform = 'translateX(0)';
        }, 100 + (index * 100)); // 100ms delay per item
    });
});