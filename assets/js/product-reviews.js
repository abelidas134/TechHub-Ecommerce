const productId = Number(new URLSearchParams(window.location.search).get('id'));
const reviewsTab = document.getElementById('tab-reviews');
const tabButton = document.querySelector('[data-bs-target="#tab-reviews"]');

function makeBars(data) {
    let html = '';
    for (let star = 5; star >= 1; star--) {
        let percent = 0;
        if (data.total_reviews > 0) {
            percent = Math.round(data.breakdown[star] / data.total_reviews * 100);
        }
        html += `
        <div class="progress-row">
          <div class="d-flex justify-content-between small"><span>${star} ★</span><span>${percent}%</span></div>
          <div class="bar-track"><div class="bar-fill" style="width:${percent}%"></div></div>
        </div>`;
    }
    return html;
}

function makeReviewItem(review) {
    let deleteHtml = '';
    if (review.is_mine) {
        deleteHtml = `<button class="btn btn-link btn-sm text-danger p-0 mt-1" type="button" data-delete="${review.review_id}">Delete my review</button>`;
    }

    let titleHtml = '';
    if (review.title) {
        titleHtml = '<strong>' + escapeHtml(review.title) + '</strong> ';
    }

    return `
    <div class="list-item">
      <span class="avatar">${escapeHtml(review.username.slice(0, 2).toUpperCase())}</span>
      <div class="list-main">
        <strong>${escapeHtml(review.username)}</strong>
        <span>${formatDate(review.created_at)}</span>
        <div class="stars mt-1">${showStars(review.rating)}</div>
        <p class="mb-0 mt-1" style="font-size:.85rem">${titleHtml}${escapeHtml(review.review_text)}</p>
        ${deleteHtml}
      </div>
    </div>`;
}

function makeForm() {
    return `
    <div id="review-form" class="card-oc mb-3" style="display:none">
      <label class="form-label">Rating</label>
      <select class="form-select mb-2" id="review-rating" style="max-width:160px">
        <option value="5">5 stars</option>
        <option value="4">4 stars</option>
        <option value="3">3 stars</option>
        <option value="2">2 stars</option>
        <option value="1">1 star</option>
      </select>
      <label class="form-label">Title</label>
      <input class="form-control mb-2" id="review-title" maxlength="100">
      <label class="form-label">Review</label>
      <textarea class="form-control mb-2" id="review-text" rows="3" maxlength="1000"></textarea>
      <button class="btn btn-primary btn-sm" type="button" id="submit-review">Submit Review</button>
      <button class="btn btn-outline-secondary btn-sm" type="button" id="cancel-review">Cancel</button>
    </div>`;
}

function submitReview() {
    const info = {
        product_id: productId,
        rating: document.getElementById('review-rating').value,
        title: document.getElementById('review-title').value,
        review_text: document.getElementById('review-text').value
    };

    postData('reviews/addReview.php', info, function (data) {
        if (data.error) {
            alert(data.error);
            return;
        }
        alert(data.message);
        loadReviews();
    });
}

function addDeleteClick(button) {
    const reviewId = button.getAttribute('data-delete');
    button.addEventListener('click', function () {
        if (!confirm('Delete your review?')) {
            return;
        }
        postData('reviews/deleteReview.php', { review_id: reviewId }, function (data) {
            if (data.error) {
                alert(data.error);
                return;
            }
            loadReviews();
        });
    });
}

function setupButtons() {
    const form = document.getElementById('review-form');

    document.getElementById('write-review').addEventListener('click', function () {
        form.style.display = 'block';
    });
    document.getElementById('cancel-review').addEventListener('click', function () {
        form.style.display = 'none';
    });
    document.getElementById('submit-review').addEventListener('click', submitReview);

    const deleteButtons = reviewsTab.querySelectorAll('[data-delete]');
    for (let i = 0; i < deleteButtons.length; i++) {
        addDeleteClick(deleteButtons[i]);
    }
}

function loadReviews() {
    getData('reviews/viewReview.php?product_id=' + productId, function (data) {
        if (data.error) {
            reviewsTab.innerHTML = '<p class="text-muted">' + escapeHtml(data.error) + '</p>';
            return;
        }

        tabButton.textContent = 'Reviews (' + data.total_reviews + ')';

        let listHtml = '<p class="text-muted">No reviews yet.</p>';
        if (data.reviews.length > 0) {
            listHtml = '';
            for (let i = 0; i < data.reviews.length; i++) {
                listHtml += makeReviewItem(data.reviews[i]);
            }
        }

        reviewsTab.innerHTML = `
        <div class="row g-4 mb-4">
          <div class="col-md-3 text-center">
            <div class="fs-1 fw-bold">${data.average_rating}</div>
            <div class="stars">${showStars(data.average_rating)}</div>
            <div class="text-muted small">Based on ${data.total_reviews} reviews</div>
          </div>
          <div class="col-md-9">${makeBars(data)}</div>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h3 class="h6 fw-bold mb-0">Customer Reviews</h3>
          <button class="btn btn-primary btn-sm" type="button" id="write-review">Write a Review</button>
        </div>
        ${makeForm()}
        ${listHtml}`;

        setupButtons();
    });
}

if (productId > 0) {
    loadReviews();
}
