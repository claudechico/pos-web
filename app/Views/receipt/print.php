<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt - <?= esc($sale['sale_number']) ?></title>
    <script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>
    <style>
        @media print {
            body { margin: 0; }
            .no-print { display: none; }
            @page { size: 80mm auto; margin: 0; }
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            line-height: 1.4;
            color: #000;
            background: #fff;
            padding: 10px;
            max-width: 80mm;
            margin: 0 auto;
        }
        
        .receipt-header {
            text-align: center;
            border-bottom: 2px dashed #000;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }
        
        .business-name {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
            text-transform: uppercase;
        }
        
        .business-info {
            font-size: 10px;
            margin: 2px 0;
        }
        
        .receipt-body {
            margin: 10px 0;
        }
        
        .receipt-info {
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px dashed #ccc;
        }
        
        .receipt-info-row {
            display: flex;
            justify-content: space-between;
            margin: 3px 0;
        }
        
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
        }
        
        .items-table th {
            text-align: left;
            border-bottom: 1px solid #000;
            padding: 5px 0;
            font-size: 10px;
        }
        
        .items-table td {
            padding: 3px 0;
            font-size: 11px;
        }
        
        .items-table .item-name {
            width: 50%;
        }
        
        .items-table .item-qty {
            text-align: center;
            width: 15%;
        }
        
        .items-table .item-price {
            text-align: right;
            width: 35%;
        }
        
        .totals {
            margin-top: 10px;
            border-top: 2px dashed #000;
            padding-top: 10px;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            margin: 5px 0;
            font-size: 11px;
        }
        
        .total-row.grand-total {
            font-weight: bold;
            font-size: 14px;
            border-top: 1px solid #000;
            padding-top: 5px;
            margin-top: 5px;
        }
        
        .receipt-footer {
            text-align: center;
            margin-top: 15px;
            padding-top: 10px;
            border-top: 2px dashed #000;
            font-size: 10px;
        }
        
        .qr-code {
            text-align: center;
            margin: 10px 0;
        }
        
        .qr-code canvas {
            border: 1px solid #000;
        }
        
        .print-actions {
            text-align: center;
            margin: 20px 0;
            padding: 20px;
        }
        
        .btn {
            padding: 10px 20px;
            margin: 5px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            background: #2563EB;
            color: white;
        }
        
        .btn:hover {
            background: #1d4ed8;
        }
        
        .btn-secondary {
            background: #6B7280;
        }
        
        .btn-secondary:hover {
            background: #4B5563;
        }
    </style>
</head>
<body>
    <div class="receipt-header">
        <?php if ($settings['logo']): ?>
            <img src="<?= base_url($settings['logo']) ?>" alt="Logo" style="max-width: 60px; margin-bottom: 5px;">
        <?php endif; ?>
        <div class="business-name"><?= esc($settings['business_name']) ?></div>
        <div class="business-info"><?= esc($settings['business_address']) ?></div>
        <div class="business-info">Tel: <?= esc($settings['business_phone']) ?></div>
        <?php if ($settings['business_email']): ?>
            <div class="business-info">Email: <?= esc($settings['business_email']) ?></div>
        <?php endif; ?>
        <?php if ($settings['tax_id']): ?>
            <div class="business-info">Tax ID: <?= esc($settings['tax_id']) ?></div>
        <?php endif; ?>
    </div>
    
    <div class="receipt-body">
        <div class="receipt-info">
            <div class="receipt-info-row">
                <span><strong>Receipt #:</strong></span>
                <span><?= esc($sale['sale_number']) ?></span>
            </div>
            <div class="receipt-info-row">
                <span><strong>Date:</strong></span>
                <span><?= date('d/m/Y H:i:s', strtotime($sale['created_at'])) ?></span>
            </div>
            <?php if ($sale['customer_name'] && $sale['customer_name'] !== 'Walk-in'): ?>
            <div class="receipt-info-row">
                <span><strong>Customer:</strong></span>
                <span><?= esc($sale['customer_name']) ?></span>
            </div>
            <?php endif; ?>
            <div class="receipt-info-row">
                <span><strong>Cashier:</strong></span>
                <span><?= esc($sale['user_name']) ?></span>
            </div>
            <div class="receipt-info-row">
                <span><strong>Payment:</strong></span>
                <span><?= ucfirst(str_replace('_', ' ', $sale['payment_method'])) ?></span>
            </div>
        </div>
        
        <table class="items-table">
            <thead>
                <tr>
                    <th class="item-name">Item</th>
                    <th class="item-qty">Qty</th>
                    <th class="item-price">Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td class="item-name"><?= esc($item['product_name']) ?></td>
                    <td class="item-qty"><?= $item['quantity'] ?></td>
                    <td class="item-price"><?= currency($item['subtotal']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <div class="totals">
            <div class="total-row">
                <span>Subtotal:</span>
                <span><?= currency($sale['subtotal']) ?></span>
            </div>
            <?php if ($sale['tax'] > 0): ?>
            <div class="total-row">
                <span>Tax (<?= $settings['tax_rate'] ?>%):</span>
                <span><?= currency($sale['tax']) ?></span>
            </div>
            <?php endif; ?>
            <?php if ($sale['discount'] > 0): ?>
            <div class="total-row">
                <span>Discount:</span>
                <span>-<?= currency($sale['discount']) ?></span>
            </div>
            <?php endif; ?>
            <div class="total-row grand-total">
                <span>TOTAL:</span>
                <span><?= currency($sale['total']) ?></span>
            </div>
        </div>
        
        <?php if ($sale['payment_method'] === 'cash'): ?>
        <div class="receipt-info" style="margin-top: 10px; padding-top: 10px; border-top: 1px dashed #ccc;">
            <div class="receipt-info-row">
                <span>Cash Received:</span>
                <span><?= currency($sale['total']) ?></span>
            </div>
            <div class="receipt-info-row">
                <span>Change:</span>
                <span><?= currency(0) ?></span>
            </div>
        </div>
        <?php endif; ?>
    </div>
    
    <div class="qr-code">
        <div style="margin-bottom: 5px; font-size: 10px; font-weight: bold;">Verification QR Code</div>
        <canvas id="qrcode"></canvas>
    </div>
    
    <div class="receipt-footer">
        <div style="margin-bottom: 5px;"><?= esc($settings['receipt_footer']) ?></div>
        <div style="font-size: 9px; color: #666;">
            This is a computer-generated receipt.<br>
            No signature required.
        </div>
    </div>
    
    <div class="print-actions no-print">
        <button onclick="window.print()" class="btn">
            <i class="fas fa-print"></i> Print Receipt
        </button>
        <button onclick="window.close()" class="btn btn-secondary">
            Close
        </button>
    </div>
    
    <script>
        // Generate QR Code
        const qrData = JSON.stringify({
            receipt: '<?= $sale['sale_number'] ?>',
            date: '<?= date('Y-m-d H:i:s', strtotime($sale['created_at'])) ?>',
            total: <?= $sale['total'] ?>,
            business: '<?= $settings['business_name'] ?>'
        });
        
        QRCode.toCanvas(document.getElementById('qrcode'), qrData, {
            width: 150,
            margin: 2,
            color: {
                dark: '#000000',
                light: '#FFFFFF'
            }
        }, function (error) {
            if (error) console.error(error);
        });
        
        // Auto-print if requested
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('autoprint') === '1') {
            window.onload = function() {
                window.print();
            };
        }
    </script>
</body>
</html>

