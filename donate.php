<?php

$program = $_GET['program'] ?? 'General Donation';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Support <?= htmlspecialchars($program) ?></title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for back arrow -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">

<div class="container py-3">

    <!-- Back Arrow at Top-Left -->
    <div class="mb-4">
        <button class="btn btn-outline-secondary" onclick="history.back()">
            <i class="fas fa-arrow-left"></i> Back
        </button>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow">
                <div class="card-body">
                    <h3 class="text-center text-success mb-3">
                        Support Program
                    </h3>

                    <p class="text-center fw-bold text-danger">
                        <?= htmlspecialchars($program) ?>
                    </p>

                    <!-- Donation Form -->
                    <form id="donationForm">
                        <input type="hidden" name="program" id="program" value="<?= htmlspecialchars($program) ?>">

                        <div class="mb-3">
                            <label>Full Name</label>
                            <input type="text" name="name" id="name" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" id="email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Phone (MTN / Airtel)</label>
                            <input type="text" name="phone" id="phone" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Donation Amount (UGX)</label>
                            <input type="number" name="amount" id="amount" class="form-control" required>
                        </div>

                        <button type="button" class="btn btn-danger w-100 py-2" id="submitDonation">
                            Donate
                        </button>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<!-- Thank You Modal -->
<div class="modal fade" id="thankYouModal" tabindex="-1" aria-labelledby="thankYouModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-success">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="thankYouModalLabel">Thank You!</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Thanks for your donation. May God bless you!
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-success" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- JS Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function() {
    $('#submitDonation').click(function() {
        let formData = {
            program: $('#program').val(),
            name: $('#name').val(),
            email: $('#email').val(),
            phone: $('#phone').val(),
            amount: $('#amount').val()
        };

        $.ajax({
            url: 'process_payment.php',
            type: 'POST',
            data: formData,
            success: function(response) {
                // Show thank you modal
                var thankYouModalEl = document.getElementById('thankYouModal');
                var thankYouModal = new bootstrap.Modal(thankYouModalEl);
                thankYouModal.show();

                // Reset form
                $('#donationForm')[0].reset();

                // Redirect when modal is closed
                thankYouModalEl.addEventListener('hidden.bs.modal', function () {
                    // Redirect back to donate.php with the program parameter
                    window.location.href = 'donation.php?program=' + encodeURIComponent($('#program').val());
                });
            },
            error: function(xhr, status, error) {
                alert('There was an error processing your donation. Please try again.');
            }
        });
    });
});
</script>

</body>
</html>
