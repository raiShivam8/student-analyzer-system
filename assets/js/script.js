// Delete confirmation
function confirmDelete() {
    return confirm("Are you sure you want to delete this record?");
}

// Simple success alert (optional)
function showAlert(msg) {
    alert(msg);
}

function toggleSidebar() {
    document.getElementById("sidebar").classList.toggle("active");
}