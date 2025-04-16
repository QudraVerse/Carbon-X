<section class="payment-section global_container">
    <div class="payment-title">
        <h2>{{ $title }}</h2>
    </div>
    <div class="payment-subtitle">
        <h3>{{ $subtitle }}</h2>
    </div>
    <div class="payment-price">
        <h3>{{ $price }}</h2>
    </div>
    <div class="payment-details">
    <p>{{ $details }}</p>
    </div> 
    <div class="form-group">
    <label>Choose Payment Method *</label>
    <div class="payment-options">
        <label class="payment-option active">
            <input type="radio" name="payment_method" value="virement_bancaire" checked>
            Virement bancaire
        </label>
        <label class="payment-option disabled">
            <input type="radio" name="payment_method" value="carte" disabled>
            Paiement par Carte
        </label>
        <label class="payment-option disabled">
            <input type="radio" name="payment_method" value="paypal" disabled>
            Paiement par PayPal
        </label>
        </div>
    </div>

    <div class="payment-details">
        <p><strong>RIB:</strong>{{ $RIB }}</p>
        <p><strong>Bank Name:</strong> {{ $Bank_Name }}</p>
    </div>

    <div class="payment-form">
        <form action="{{ route('userstorepayment') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label for="user_name">Your Name *</label>
                <input type="text" name="user_name" id="user_name" class="form-control" placeholder="Enter your name" required>
            </div>

            <div class="form-group">
                <label for="email">Your Email *</label>
                <input type="email" name="email" id="email" class="form-control" placeholder="Enter your email" required>
            </div>

            <div class="form-group">
                <label for="payment_justification">Upload Payment Justification *</label>
                <input type="file" name="payment_justification" id="payment_justification" class="form-control" accept=".pdf, .jpg, .jpeg, .png" required>
            </div>

            <div class="form-group">
                <label for="message">Message</label>
                <textarea name="message" id="message" class="form-control" rows="4" placeholder="Optional message"></textarea>
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary">Submit Payment</button>
            </div>
        </form>
    </div>
</section>

<style>
    .payment-section {
        padding: 20px;
        background-color: #f9f9f9;
        border-radius: 10px;
        max-width: 600px;
        margin: 0 auto;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    .payment-title h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #2c3e50;
    }
    .payment-details {
        background-color: #ecf0f1;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 20px;
        font-size: 16px;
    }
    .payment-details p {
        margin: 0;
        line-height: 1.5;
    }
    .payment-form .form-group {
        margin-bottom: 15px;
    }
    .payment-form label {
        font-weight: bold;
        color: #2c3e50;
        display: block;
        margin-bottom: 5px;
    }
    .payment-form .form-control {
        width: 100%;
        padding: 10px;
        border: 1px solid #bdc3c7;
        border-radius: 5px;
        font-size: 14px;
    }
    .payment-form .btn-primary {
        background-color: #3498db;
        color: #fff;
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 16px;
    }
    .payment-form .btn-primary:hover {
        background-color: #2980b9;
    }

    .payment-options {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.payment-option {
    background-color: #fff;
    border: 2px solid #bdc3c7;
    padding: 10px 15px;
    border-radius: 5px;
    cursor: pointer;
    color: #2c3e50;
    display: flex;
    align-items: center;
    gap: 10px;
    transition: border-color 0.3s, background-color 0.3s;
}

.payment-option input[type="radio"] {
    accent-color: #3498db;
}

.payment-option.active {
    border-color: #3498db;
    background-color: #ecf6fc;
}

.payment-option.disabled {
    background-color: #e0e0e0;
    border-color: #ccc;
    color: #888;
    cursor: not-allowed;
}

.payment-option.disabled input {
    cursor: not-allowed;
}

</style>
