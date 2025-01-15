<?php
require_once 'db_connection.php';
session_start();

// Kontrollera om admin är inloggad
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistik</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 0; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .container { width: 80%; max-width: 1200px; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); text-align: center; }
        h1 { margin-bottom: 20px; }
        button { margin: 20px 0; padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #0056b3; }
        #charts { margin-top: 40px; display: flex; justify-content: center; align-items: center; flex-wrap: wrap; gap: 20px; }
        canvas { max-width: 600px; max-height: 400px; border: 1px solid #ddd; border-radius: 8px; background: #f9f9f9; }
        #statsContainer ul { list-style: none; padding: 10px; margin: 20px 0; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Statistik</h1>
        <div id="statsContainer">
            <p>Totala intäkter: <span id="totalRevenue">0 SEK</span></p>
            <h3>Mest populära produkter:</h3>
            <ul id="popularProductsList"></ul>
        </div>
        <button onclick="loadStatistics()">Ladda om statistik</button>
        <button onclick="window.location.href='admin_dashboard.php'">Kontrollpanelen</button>
        <div id="charts">
            <canvas id="popularProductsCanvas" width="600" height="400"></canvas>
        </div>
    </div>
    <script>
        function loadStatistics() {
            fetch("fetch_statistics.php")
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        document.getElementById("statsContainer").innerHTML = '<p style="color:red;">${data.error}</p>';
                        return;
                    }

                    // Uppdatera textstatistik
                    document.getElementById("totalRevenue").textContent = `${data.totalRevenue.toLocaleString()} SEK`;
                    const productsList = document.getElementById("popularProductsList");
                    productsList.innerHTML = "";
                    data.popularProducts.forEach(product => {
                        const listItem = document.createElement("li");
                        listItem.textContent = `${product.product_name} - ${product.quantity} sålda`;
                        productsList.appendChild(listItem);
                    });

                    // Rita graf på canvas
                    drawBarChart(data.productLabels, data.productQuantities);
                })
                .catch(error => {
                    document.getElementById("statsContainer").innerHTML = '<p style="color:red;">Kunde inte ladda statistik: ${error.message}</p>';
                });
        }

        function drawBarChart(labels, data) {
            const canvas = document.getElementById("popularProductsCanvas");
            const ctx = canvas.getContext("2d");

            // Rensa canvas
            ctx.clearRect(0, 0, canvas.width, canvas.height);

            // Inställningar
            const barWidth = 50;
            const barGap = 30;
            const chartHeight = canvas.height - 50;
            const chartWidth = canvas.width - 50;
            const maxData = Math.max(...data);
            const scale = chartHeight / maxData;

            // Rita axlar
            ctx.beginPath();
            ctx.moveTo(40, 10);
            ctx.lineTo(40, chartHeight + 10);
            ctx.lineTo(chartWidth + 10, chartHeight + 10);
            ctx.strokeStyle = "#333";
            ctx.stroke();

            // Rita staplar
            labels.forEach((label, index) => {
                const barHeight = data[index] * scale;
                const x = 50 + index * (barWidth + barGap);
                const y = chartHeight + 10 - barHeight;

                // Rita stapeln
                ctx.fillStyle = "#007bff";
                ctx.fillRect(x, y, barWidth, barHeight);

                // Etikett för stapel
                ctx.fillStyle = "#000";
                ctx.font = "14px Arial";
                ctx.textAlign = "center";
                ctx.fillText(data[index], x + barWidth / 2, y - 5);

                // Etikett för produkt
                ctx.fillText(label, x + barWidth / 2, chartHeight + 30);
            });
        }

        // Ladda initial statistik
        document.addEventListener("DOMContentLoaded", loadStatistics);
    </script>
</body>
</html>

