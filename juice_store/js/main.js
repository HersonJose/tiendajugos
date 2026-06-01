// FreshSip Store - Main JS

// ── MODAL ──
function openModal(id, name, price, desc, img, cat) {
    document.getElementById('modal-name').textContent = name;
    document.getElementById('modal-price').textContent = parseFloat(price).toFixed(2);
    document.getElementById('modal-desc').textContent = desc;
    document.getElementById('modal-img').src = img;
    document.getElementById('modal-cat').textContent = cat.toUpperCase();
    document.getElementById('review-product-id').value = id;
    document.getElementById('modal').classList.add('open');
    loadReviews(id);
    document.body.style.overflow = 'hidden';
}

function closeModal(e) {
    if (!e || e.target === document.getElementById('modal')) {
        document.getElementById('modal').classList.remove('open');
        document.body.style.overflow = '';
    }
}

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeModal();
});

// ── LOAD REVIEWS (via AJAX) ──
function loadReviews(productId) {
    document.getElementById('reviews-list').innerHTML = '<p style="color:var(--text-muted); font-size:0.85rem">Cargando reseñas...</p>';
    fetch(`get_reviews.php?product_id=${productId}`)
        .then(r => r.json())
        .then(data => {
            const list = document.getElementById('reviews-list');
            if (data.length === 0) {
                list.innerHTML = '<p style="color:var(--text-muted); font-size:0.85rem">Sin reseñas aún.</p>';
                return;
            }
            list.innerHTML = data.map(r => `
                <div class="review-item">
                    <div class="review-email">👤 ${r.user_email}</div>
                    <div class="review-comment">${r.comment}</div>
                </div>
            `).join('');
        })
        .catch(() => {
            document.getElementById('reviews-list').innerHTML = '<p style="color:var(--text-muted); font-size:0.85rem">Error al cargar reseñas.</p>';
        });
}

// ── SUBMIT REVIEW ──
function submitReview() {
    const email = document.getElementById('review-email').value.trim();
    const comment = document.getElementById('review-comment').value.trim();
    const productId = document.getElementById('review-product-id').value;
    const msg = document.getElementById('review-msg');

    if (!email || !comment) {
        msg.style.color = '#ff6b6b';
        msg.textContent = '⚠️ Por favor completa todos los campos.';
        return;
    }

    const params = new URLSearchParams({ product_id: productId, email, comment });
    fetch('add_review.php', { method: 'POST', body: params })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                msg.style.color = 'var(--accent)';
                msg.textContent = '✅ Reseña enviada!';
                document.getElementById('review-email').value = '';
                document.getElementById('review-comment').value = '';
                loadReviews(productId);
            } else {
                msg.style.color = '#ff6b6b';
                msg.textContent = '❌ Error: ' + (data.error || 'Intenta de nuevo');
            }
        })
        .catch(() => {
            msg.style.color = '#ff6b6b';
            msg.textContent = '❌ Error de conexión.';
        });
}

// ── CARD HOVER EFFECT ──
document.querySelectorAll('.product-card').forEach(card => {
    card.addEventListener('mousemove', (e) => {
        const rect = card.getBoundingClientRect();
        const x = ((e.clientX - rect.left) / rect.width - 0.5) * 8;
        const y = ((e.clientY - rect.top) / rect.height - 0.5) * 8;
        card.style.transform = `translateY(-6px) rotateX(${-y}deg) rotateY(${x}deg)`;
    });
    card.addEventListener('mouseleave', () => {
        card.style.transform = '';
    });
});
