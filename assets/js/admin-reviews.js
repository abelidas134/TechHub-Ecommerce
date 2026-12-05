let allReviews = [];
let statusFilter = 'all';
let ratingFilter = 0;

const statCards = document.querySelectorAll('.stat-card');
const filterButtons = document.querySelectorAll('#tab-mod .btn-group button');
const ratingSelect = document.querySelector('#tab-mod select');
const tableBody = document.querySelector('#tab-mod tbody');
const ratingCard = document.querySelector('#tab-feedback .col-lg-4 .card-oc');
const feedbackCard = document.querySelector('#tab-feedback .col-lg-8 .card-oc');
const mostWishedCard = document.querySelector('#tab-wish .col-lg-5 .card-oc');
const recentWishBody = document.querySelector('#tab-wish tbody');

function setStat(index, value, note) {
    statCards[index].querySelector('.stat-value').textContent = value;
    if (note) {
        statCards[index].querySelector('.stat-note').textContent = note;
    }
}

function showStats(stats) {
    setStat(0, stats.average_rating + ' / 5', 'From ' + stats.approved + ' approved reviews');
    setStat(1, stats.pending);
    setStat(2, stats.total, stats.approved + ' approved · ' + stats.hidden + ' hidden');
    setStat(3, stats.wishlist_saves);

    filterButtons[0].textContent = 'All (' + stats.total + ')';
    filterButtons[1].textContent = 'Pending (' + stats.pending + ')';
    filterButtons[2].textContent = 'Approved (' + stats.approved + ')';
    filterButtons[3].textContent = 'Hidden (' + stats.hidden + ')';
}

function makeRow(review) {
    let approveButton = '';
    if (review.status !== 'approved') {
        approveButton = `<button class="btn btn-primary btn-sm" type="button" data-action="approved" data-id="${review.review_id}"><i class="bi bi-check"></i> Approve</button>`;
    }

    let hideButton = '';
    if (review.status !== 'hidden') {
        hideButton = `<button class="btn btn-outline-secondary btn-sm" type="button" data-action="hidden" data-id="${review.review_id}"><i class="bi bi-eye-slash"></i> Hide</button>`;
    }

    return `
    <tr>
      <td><div class="d-flex align-items-center gap-2"><div class="ph-img" style="width:44px"></div><strong class="small">${escapeHtml(review.product_name)}</strong></div></td>
      <td>${escapeHtml(review.username)}</td>
      <td class="text-warning">${showStars(review.rating)}</td>
      <td><strong class="small">${escapeHtml(review.title)}</strong><div class="text-muted small">${escapeHtml(review.review_text)}</div></td>
      <td class="small">${formatDate(review.created_at)}</td>
      <td>${statusBadge(review.status)}</td>
      <td>
        <div class="d-flex gap-1">
          ${approveButton}
          ${hideButton}
          <button class="btn btn-outline-secondary btn-sm" type="button" data-action="delete" data-id="${review.review_id}"><i class="bi bi-trash"></i></button>
        </div>
      </td>
    </tr>`;
}

function afterAction(data) {
    if (data.error) {
        alert(data.error);
        return;
    }
    loadPage();
}

function addActionClick(button) {
    const reviewId = button.getAttribute('data-id');
    const action = button.getAttribute('data-action');

    button.addEventListener('click', function () {
        if (action === 'delete') {
            if (!confirm('Delete this review permanently?')) {
                return;
            }
            postData('reviews/deleteReview.php', { review_id: reviewId }, afterAction);
        } else {
            postData('reviews/moderateReview.php', { review_id: reviewId, status: action }, afterAction);
        }
    });
}

function showTable() {
    let html = '';
    for (let i = 0; i < allReviews.length; i++) {
        const review = allReviews[i];
        const statusMatches = statusFilter === 'all' || review.status === statusFilter;
        const ratingMatches = ratingFilter === 0 || Number(review.rating) === ratingFilter;
        if (statusMatches && ratingMatches) {
            html += makeRow(review);
        }
    }

    if (html === '') {
        html = '<tr><td colspan="7" class="text-center text-muted">No reviews found.</td></tr>';
    }
    tableBody.innerHTML = html;

    const actionButtons = tableBody.querySelectorAll('button[data-action]');
    for (let i = 0; i < actionButtons.length; i++) {
        addActionClick(actionButtons[i]);
    }
}

function showRatingOverview(data) {
    let bars = '';
    for (let star = 5; star >= 1; star--) {
        let percent = 0;
        if (data.stats.approved > 0) {
            percent = Math.round(data.breakdown[star] / data.stats.approved * 100);
        }
        bars += `
        <div class="progress-row">
          <div class="d-flex justify-content-between small"><span>${star} ★</span><span>${data.breakdown[star]}</span></div>
          <div class="bar-track"><div class="bar-fill" style="width:${percent}%"></div></div>
        </div>`;
    }

    let topHtml = '';
    for (let i = 0; i < data.top_products.length; i++) {
        const product = data.top_products[i];
        topHtml += `
        <div class="list-item">
          <div class="ph-img" style="width:44px"></div>
          <div class="list-main"><strong>${escapeHtml(product.name)}</strong><span>${product.total_reviews} reviews</span></div>
          <strong>★ ${Number(product.average_rating).toFixed(1)}</strong>
        </div>`;
    }

    ratingCard.innerHTML = `
    <h2 class="mb-3">Rating Overview</h2>
    <div class="text-center mb-3">
      <div class="fw-bold" style="font-size:3rem;line-height:1">${data.stats.average_rating}</div>
      <div class="stars fs-6">${showStars(data.stats.average_rating)}</div>
      <div class="text-muted small">${data.stats.approved} approved reviews</div>
    </div>
    ${bars}
    <hr>
    <h3 class="text-muted" style="font-size:.7rem;text-transform:uppercase;letter-spacing:.06em">Top-rated products</h3>
    ${topHtml}`;
}

function showFeedback(reviews) {
    let html = '';
    const latest = Math.min(reviews.length, 4);

    for (let i = 0; i < latest; i++) {
        const review = reviews[i];
        let style = '';
        let followUp = '';
        if (Number(review.rating) <= 3) {
            style = ' style="background:#FFFBEB;border-radius:10px;padding:.8rem;margin-bottom:.6rem;border:none"';
            followUp = '<span class="badge-status b-amber no-dot">Needs follow-up</span>';
        }

        html += `
        <div class="list-item"${style}>
          <span class="avatar">${escapeHtml(review.username.slice(0, 2).toUpperCase())}</span>
          <div class="list-main">
            <strong>${escapeHtml(review.username)}</strong>
            <span>on ${escapeHtml(review.product_name)} · ${formatDate(review.created_at)}</span>
            <div class="stars mt-1">${showStars(review.rating)}</div>
            <p class="mb-0 mt-1 small"><strong>${escapeHtml(review.title)}</strong> ${escapeHtml(review.review_text)}</p>
          </div>
          ${followUp}
        </div>`;
    }

    feedbackCard.innerHTML = `
    <h2 class="mb-1">Customer Feedback</h2>
    <p class="text-muted small mb-3">Latest written feedback. Low ratings are highlighted for follow-up.</p>
    ${html}`;
}

function stockBadge(stock) {
    if (stock <= 0) {
        return '<span class="badge-status b-red">Out of Stock</span>';
    }
    if (stock <= 5) {
        return '<span class="badge-status b-amber">Low Stock</span>';
    }
    return '<span class="badge-status b-green">In Stock</span>';
}

function showWishlistInsights(data) {
    let mostHtml = '';
    let highest = 1;
    if (data.most_wishlisted.length > 0) {
        highest = Number(data.most_wishlisted[0].saves);
    }

    for (let i = 0; i < data.most_wishlisted.length; i++) {
        const product = data.most_wishlisted[i];
        const width = Math.round(product.saves / highest * 100);
        const label = Number(product.saves) === 1 ? ' save' : ' saves';
        mostHtml += `
        <div class="list-item">
          <div class="ph-img" style="width:44px"></div>
          <div class="list-main"><strong>${escapeHtml(product.name)}</strong>
            <div class="bar-track mt-1"><div class="bar-fill" style="width:${width}%"></div></div>
          </div>
          <strong>${product.saves}${label}</strong>
        </div>`;
    }
    mostWishedCard.innerHTML = '<h2 class="mb-3">Most Wishlisted Products</h2>' + mostHtml;

    let rowsHtml = '';
    for (let i = 0; i < data.recent.length; i++) {
        const item = data.recent[i];
        rowsHtml += `
        <tr>
          <td>${escapeHtml(item.username)}</td>
          <td>${escapeHtml(item.product_name)}</td>
          <td>${stockBadge(Number(item.stock))}</td>
          <td>${formatDate(item.added_at)}</td>
        </tr>`;
    }
    recentWishBody.innerHTML = rowsHtml;
}

function loadPage() {
    getData('reviews/adminReviews.php', function (data) {
        if (data.error) {
            tableBody.innerHTML = '<tr><td colspan="7" class="text-center text-muted">' + escapeHtml(data.error) + '</td></tr>';
            return;
        }
        allReviews = data.reviews;
        showStats(data.stats);
        showTable();
        showRatingOverview(data);
        showFeedback(data.reviews);
    });

    getData('wishlist/adminWishlist.php', function (data) {
        if (!data.error) {
            showWishlistInsights(data);
        }
    });
}

function addFilterClick(button, name) {
    button.addEventListener('click', function () {
        statusFilter = name;
        for (let i = 0; i < filterButtons.length; i++) {
            filterButtons[i].className = 'btn btn-outline-secondary btn-sm';
        }
        button.className = 'btn btn-primary btn-sm';
        showTable();
    });
}

const filterNames = ['all', 'pending', 'approved', 'hidden'];
for (let i = 0; i < filterButtons.length; i++) {
    addFilterClick(filterButtons[i], filterNames[i]);
}

ratingSelect.addEventListener('change', function () {
    ratingFilter = parseInt(ratingSelect.value);
    if (isNaN(ratingFilter)) {
        ratingFilter = 0;
    }
    showTable();
});

loadPage();
