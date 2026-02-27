// JavaScript untuk Coffee Shop Website

// Fungsi delete dengan konfirmasi
function confirmDelete(id, name) {
    if (confirm(`Apakah Anda yakin ingin menghapus menu "${name}"?`)) {
        window.location.href = `delete.php?id=${id}`;
    }
}

// Fungsi untuk filter kategori
function filterByCategory() {
    const category = document.getElementById('categoryFilter');
    if (category && category.value) {
        window.location.href = `index.php?category=${category.value}`;
    }
}

// Fungsi untuk sort
function sortBy() {
    const sort = document.getElementById('sortBy');
    if (sort && sort.value) {
        window.location.href = `index.php?sort=${sort.value}`;
    }
}

// Toast notification
function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.textContent = message;
    document.body.appendChild(toast);

    setTimeout(() => {
        toast.classList.add('show');
    }, 10);

    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => {
            document.body.removeChild(toast);
        }, 300);
    }, 3000);
}

// Modal functions
function openModal(modalId) {
    document.getElementById(modalId).classList.add('active');
}

function closeModal(modalId) {
    document.getElementById(modalId).classList.remove('active');
}

// Close modal when clicking outside
window.addEventListener('click', function(event) {
    const modals = document.querySelectorAll('.modal.active');
    modals.forEach(modal => {
        if (event.target === modal) {
            modal.classList.remove('active');
        }
    });
});

// Validate form before submit
function validateForm(event) {
    const name = document.getElementById('name').value.trim();
    const description = document.getElementById('description').value.trim();
    const price = document.getElementById('price').value.trim();
    const category = document.getElementById('category').value.trim();

    if (!name || !description || !price || !category) {
        event.preventDefault();
        alert('Semua field harus diisi!');
        return false;
    }

    if (isNaN(price) || price <= 0) {
        event.preventDefault();
        alert('Harga harus berupa angka positif!');
        return false;
    }

    return true;
}

// Page load animations
document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.menu-card');
    cards.forEach((card, index) => {
        card.style.animation = `fadeInUp 0.5s ease-out ${index * 0.1}s both`;
    });
});

// Fade in up animation
const style = document.createElement('style');
style.textContent = `
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .toast {
        position: fixed;
        bottom: 20px;
        right: 20px;
        padding: 1rem 1.5rem;
        border-radius: 5px;
        max-width: 300px;
        opacity: 0;
        transform: translateY(20px);
        transition: all 0.3s;
        z-index: 9999;
    }
    
    .toast.show {
        opacity: 1;
        transform: translateY(0);
    }
    
    .toast-success {
        background-color: rgba(76, 175, 80, 0.9);
        color: white;
    }
    
    .toast-error {
        background-color: rgba(255, 107, 107, 0.9);
        color: white;
    }
`;
document.head.appendChild(style);
