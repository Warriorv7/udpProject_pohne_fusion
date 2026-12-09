<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Phone Fusion - Payment</title>
<link rel="stylesheet" href="style.css">

<style>
/* Delivery Details Form */

.customerDetails {
    width: 100%;
    box-sizing: border-box;
    margin: 20px 0;
    padding: 20px;
    border: 1px solid #6685a5;
    border-radius: 12px;
}

.customerDetails h3 {
    margin: 0 0 20px;
}

.customerField {
    display: flex;
    flex-direction: column;
    width: 100%;
    margin-bottom: 18px;
}

.customerField label {
    display: block;
    width: 100%;
    margin-bottom: 8px;
    font-weight: bold;
    text-align: left;
}

.customerField input,
.customerField textarea {
    display: block;
    width: 100%;
    max-width: 100%;
    box-sizing: border-box;
    padding: 13px 14px;
    margin: 0;
    border: 1px solid #6685a5;
    border-radius: 8px;
    font-size: 15px;
    font-family: inherit;
}

.customerField textarea {
    min-height: 100px;
    resize: vertical;
}

.customerField:last-child {
    margin-bottom: 0;
}

@media (max-width: 520px) {
    .customerDetails {
        padding: 14px;
    }
}
</style>
</head>

<body>

<div class="header"></div>

<section class="page active">

<h2>Payment</h2>

<h3 id="amount">Total Amount: ₹0</h3>


<!-- DELIVERY DETAILS -->

<div class="customerDetails">

    <h3>Delivery Details</h3>

    <div class="customerField">
        <label for="customerName">Full Name</label>

        <input
            type="text"
            id="customerName"
            maxlength="120"
            placeholder="Enter your full name"
            autocomplete="name"
            required
        >
    </div>


    <div class="customerField">
        <label for="customerMobile">Mobile Number</label>

        <input
            type="tel"
            id="customerMobile"
            maxlength="10"
            inputmode="numeric"
            placeholder="Enter 10-digit mobile number"
            autocomplete="tel"
            required
        >
    </div>


    <div class="customerField">
        <label for="customerAddress">Full Delivery Address</label>

        <textarea
            id="customerAddress"
            rows="4"
            maxlength="500"
            placeholder="House / Flat No., Street, Area, City, State, PIN Code"
            autocomplete="street-address"
            required
        ></textarea>
    </div>

</div>


<!-- UPI PAYMENT -->

<div class="paymentBox">

    <label>
        <input
            type="radio"
            name="payment"
            onclick="paymentType('UPI')"
        >
        UPI
    </label>

    <div id="upi" class="paymentDetails">
        <input
            id="upiId"
            placeholder="Enter UPI ID"
        >
    </div>

</div>


<!-- NET BANKING -->

<div class="paymentBox">

    <label>
        <input
            type="radio"
            name="payment"
            onclick="paymentType('BANK')"
        >
        Net Banking
    </label>

    <div id="bank" class="paymentDetails">

        <select id="bankName">
            <option value="">Select Bank</option>
            <option>SBI</option>
            <option>HDFC Bank</option>
            <option>ICICI Bank</option>
            <option>Axis Bank</option>
            <option>Bank of Baroda</option>
        </select>

    </div>

</div>


<!-- CREDIT CARD -->

<div class="paymentBox">

    <label>
        <input
            type="radio"
            name="payment"
            onclick="paymentType('CARD')"
        >
        Credit Card
    </label>

    <div id="card" class="paymentDetails">

        <input
            id="cardName"
            placeholder="Card Holder Name"
        >

        <input
            id="cardNumber"
            maxlength="16"
            placeholder="16 Digit Card Number"
        >

        <input
            id="expiry"
            type="month"
        >

        <input
            id="cvv"
            maxlength="3"
            placeholder="CVV"
        >

    </div>

</div>


<!-- EMI PAYMENT -->

<div class="paymentBox">

    <label>
        <input
            type="radio"
            name="payment"
            onclick="paymentType('EMI')"
        >
        EMI
    </label>

    <div id="emi" class="paymentDetails">

        <select
            id="emiPlan"
            onchange="calculateEMI()"
        >
            <option value="">Select EMI Plan</option>
            <option value="1">1 Month - 2%</option>
            <option value="6">6 Months - 6%</option>
            <option value="9">9 Months - 8%</option>
            <option value="12">12 Months - 10%</option>
        </select>

        <div id="emiResult"></div>

    </div>

</div>


<button onclick="payNow()">Continue</button>

<p id="paymentMessage" role="status"></p>

</section>


<script src="data.js"></script>
<script src="app.js"></script>

<script>

let paymentMethod = "";


/* PAYMENT METHOD */

function paymentType(type) {

    paymentMethod = type;

    document.querySelectorAll(".paymentDetails").forEach(function(x) {
        x.style.display = "none";
    });

    document.getElementById({
        UPI: "upi",
        BANK: "bank",
        CARD: "card",
        EMI: "emi"
    }[type]).style.display = "block";

}


/* EMI CALCULATION */

function calculateEMI() {

    let months = Number(
        document.getElementById("emiPlan").value
    );

    if (!months) return;

    let base = Number(
        localStorage.getItem("baseAmount")
    );

    let rate = {
        1: 2,
        6: 6,
        9: 8,
        12: 10
    }[months];

    let total = base + base * rate / 100;

    localStorage.setItem("finalAmount", total);

    document.getElementById("amount").innerHTML =
        "Total Amount: ₹" + total.toFixed(2);

    document.getElementById("emiResult").innerHTML =
        "Original Amount: ₹" + base.toFixed(2) + "<br>" +
        "Charge: ₹" + (base * rate / 100).toFixed(2) + "<br>" +
        "Total: ₹" + total.toFixed(2) + "<br>" +
        "Monthly EMI: ₹" + (total / months).toFixed(2);

}


/* SAVE ORDER */

async function finishPayment() {

    if (!requireCustomerLogin()) return;

    let items = JSON.parse(
        localStorage.getItem("paymentItems") || "[]"
    );

    if (!items.length) {
        alert("Cart is empty!");
        return;
    }

    const orderItems = items
        .filter(x => products[x.id])
        .map(x => ({
            product: products[x.id].name,
            price: Number(products[x.id].price),
            qty: Number(x.qty)
        }));

    if (!orderItems.length) {

        document.getElementById("paymentMessage").textContent =
            "Your cart has no available products. Please return to the catalogue.";

        return;
    }


    // CUSTOMER DETAILS

    const customerName = document
        .getElementById("customerName")
        .value.trim();

    const customerMobile = document
        .getElementById("customerMobile")
        .value.replace(/\D/g, "");

    const customerAddress = document
        .getElementById("customerAddress")
        .value.trim();


    if (
        !customerName ||
        !/^[6-9]\d{9}$/.test(customerMobile) ||
        !customerAddress
    ) {

        document.getElementById("paymentMessage").textContent =
            "Enter your name, valid 10-digit mobile number and full address.";

        return;
    }


    // SEND ORDER TO PHP

    const response = await fetch("save_order.php", {

        method: "POST",

        headers: {
            "Content-Type": "application/json"
        },

        body: JSON.stringify({

            items: orderItems,

            payment: paymentMethod,

            status: "Confirmed",

            customer_name: customerName,

            customer_mobile: customerMobile,

            customer_address: customerAddress

        })

    });


    const result = await response.json();


    if (!response.ok || !result.success) {

        document.getElementById("paymentMessage").textContent =
            result.message || "Order could not be saved. Check database connection.";

        return;
    }


    localStorage.removeItem("cart");

    localStorage.removeItem("buyNow");

    localStorage.removeItem("paymentItems");

    location.href = "orders.php";

}


/* CONTINUE BUTTON */

function payNow() {

    if (!paymentMethod) {

        alert("Please select payment method!");

        return;
    }


    if (
        paymentMethod === "UPI" &&
        !document.getElementById("upiId").value
    ) {

        alert("Enter UPI ID!");

        return;
    }


    if (
        paymentMethod === "BANK" &&
        !document.getElementById("bankName").value
    ) {

        alert("Select bank!");

        return;
    }


    if (paymentMethod === "CARD") {

        if (
            !cardName.value ||
            !cardNumber.value ||
            !expiry.value ||
            !cvv.value
        ) {

            alert("Enter all card details!");

            return;
        }


        if (
            cardNumber.value.length !== 16 ||
            cvv.value.length !== 3
        ) {

            alert("Enter valid card details!");

            return;
        }

    }


    if (
        paymentMethod === "EMI" &&
        !emiPlan.value
    ) {

        alert("Select EMI plan!");

        return;
    }


    finishPayment().catch(function() {

        document.getElementById("paymentMessage").textContent =
            "Server/database error. Run this project through XAMPP/WAMP.";

    });

}


/* PAGE LOAD */

document.addEventListener("DOMContentLoaded", async function() {

    if (!isCustomerLoggedIn()) {

        localStorage.setItem(
            "pfAfterLogin",
            location.href
        );

        alert("Payment se pehle login karna zaroori hai.");

        location.href =
            "login.php?next=" + encodeURIComponent(location.href);

        return;
    }


    if (window.loadDatabaseProducts) {
        await window.loadDatabaseProducts();
    }


    let items =
        JSON.parse(localStorage.getItem("paymentItems") || "null") ||
        JSON.parse(localStorage.getItem("buyNow") || "[]");


    if (!items.length) {

        location.href = "home.php";

        return;
    }


    localStorage.setItem(
        "paymentItems",
        JSON.stringify(items)
    );


    items = items.filter(x => products[x.id]);


    if (!items.length) {

        alert("Your cart has no available products.");

        location.href = "product.php";

        return;
    }


    let total = items.reduce(
        (a, x) => a + products[x.id].price * x.qty,
        0
    );


    localStorage.setItem("baseAmount", total);

    localStorage.setItem("finalAmount", total);


    document.getElementById("amount").innerHTML =
        "Total Amount: ₹" + total.toLocaleString();

});

</script>

</body>
</html>