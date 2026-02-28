<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction Form</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            background: #ffffff;
            font-family: 'Segoe UI', Arial, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .wrapper {
            width: 100%;
            max-width: 420px;
            padding: 40px 36px;
            border: 1px solid #000000;
            border-radius: 10px;
        }

        .store-name {
            font-size: 1.3rem;
            font-weight: 700;
            color: #000000;
            text-align: center;
            margin-bottom: 6px;
            letter-spacing: 0.04em;
        }

        .page-sub {
            font-size: 0.85rem;
            color: #555555;
            text-align: center;
            margin-bottom: 28px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            font-size: 0.875rem;
            font-weight: 600;
            color: #000000;
            margin-bottom: 6px;
        }

        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #000000;
            border-radius: 6px;
            background: #ffffff;
            color: #000000;
            font-size: 0.95rem;
            font-family: inherit;
            outline: none;
            transition: border-color 0.15s;
        }

        input[type="text"]:focus,
        input[type="number"]:focus {
            border-color: #14532d;
        }

        input::placeholder {
            color: #aaaaaa;
        }

        .btn {
            width: 100%;
            padding: 11px;
            background: #14532d;
            color: #ffffff;
            border: none;
            border-radius: 6px;
            font-size: 0.95rem;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            margin-top: 8px;
            transition: background 0.15s;
        }

        .btn:hover  { background: #166534; }
        .btn:active { background: #052e16; }

        .divider {
            border: none;
            border-top: 1px solid #e0e0e0;
            margin: 24px 0;
        }

        .note {
            font-size: 0.78rem;
            color: #666666;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="wrapper">
    <div class="store-name">MY STORE</div>
    <div class="page-sub">Enter transaction details below</div>

    <form action="process.php" method="POST">

        <div class="form-group">
            <label for="item_name">Item Name</label>
            <input type="text" id="item_name" name="item_name"
                   placeholder="e.g. Wireless Mouse" required>
        </div>

        <div class="form-group">
            <label for="price">Price (per item)</label>
            <input type="number" id="price" name="price"
                   placeholder="e.g. 599.00" min="0" step="0.01" required>
        </div>

        <div class="form-group">
            <label for="quantity">Quantity</label>
            <input type="number" id="quantity" name="quantity"
                   placeholder="e.g. 3" min="1" required>
        </div>

        <button type="submit" class="btn">Process Transaction</button>

    </form>

    <hr class="divider">
    <p class="note">Uses POST method. All fields are required.</p>
</div>

</body>
</html>