const reviewsCard = document.querySelector('#reviews .card-oc');

const oldItems = reviewsCard.querySelectorAll('.list-item');
for (let i = 0; i < oldItems.length; i++) {
    oldItems[i].remove();
}

function makeReviewItem(review) {
    let titleHtml = '';
    if (review.title) {
        titleHtml = '<strong>' + escapeHtml(review.title) + '</strong> ';
    }

    return `
    <div class="list-item">
      <div class="ph-img" style="width:64px"></div>
      <div class="list-main">
        <a href="product.html?id=${review.product_id}"><strong>${escapeHtml(review.product_name)}</strong></a>
        <span>Reviewed on ${formatDate(review.created_at)}</span>
        <div class="stars mt-1">${showStars(review.rating)}</div>
        <p class="mb-0 mt-1" style="font-size:.85rem">${titleHtml}${escapeHtml(review.review_text)}</p>
      </div>
      ${statusBadge(review.status)}
    </div>`;
}

getData('reviews/myReviews.php', function (data) {
    if (data.error) {
        reviewsCard.innerHTML += '<p class="text-muted">' + escapeHtml(data.error) + '</p>';
        return;
    }

    if (data.reviews.length === 0) {
        reviewsCard.innerHTML += '<p class="text-muted">You have not written any reviews yet.</p>';
        return;
    }

    let html = '';
    for (let i = 0; i < data.reviews.length; i++) {
        html += makeReviewItem(data.reviews[i]);
    }
    reviewsCard.innerHTML += html;
});
