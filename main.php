<?php
$monthLabels = [];
$ordersByMonth = [];
$monthKeys = [];
$totalOrders = 0;
$peakOrders = 0;
$peakMonth = '—';

for ($offset = 11; $offset >= 0; $offset--) {
    $monthStart = new DateTime('first day of this month');
    $monthStart->modify('-' . $offset . ' months');
    $monthKeys[] = $monthStart->format('Y-m');
    $monthLabels[] = $monthStart->format('M y');
    $ordersByMonth[$monthStart->format('Y-m')] = 0;
}

$con = new mysqli('localhost', 'root', '', 'icaink_db');
if (!$con->connect_error) {
    $startDate = $monthKeys[0] . '-01';
    $stmt = $con->prepare('SELECT DATE_FORMAT(order_date_added, "%Y-%m") AS order_month, COUNT(*) AS total FROM tbl_order WHERE order_date_added >= ? GROUP BY order_month ORDER BY order_month');
    if ($stmt) {
        $stmt->bind_param('s', $startDate);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            if (isset($ordersByMonth[$row['order_month']])) {
                $ordersByMonth[$row['order_month']] = (int) $row['total'];
            }
        }
        $stmt->close();
    }
    $con->close();
}

foreach ($ordersByMonth as $key => $count) {
    $totalOrders += $count;
    if ($count > $peakOrders) {
        $peakOrders = $count;
        $peakMonth = (new DateTime($key . '-01'))->format('F');
    }
}
$averageOrders = round($totalOrders / 12, 1);
?>
<div class="dashboard-content">
  <header class="dashboard-heading">
    <div>
      <p class="dashboard-eyebrow">OVERVIEW</p>
      <h2>Order activity</h2>
      <p class="dashboard-subtitle">A look at your order volume over the last 12 months.</p>
    </div>
    <span class="dashboard-period">Last 12 months</span>
  </header>

  <section class="dashboard-metrics" aria-label="Order summary">
    <article class="metric-card">
      <span class="metric-label">Total orders</span>
      <strong><?php echo number_format($totalOrders); ?></strong>
      <span class="metric-note">Across the selected period</span>
    </article>
    <article class="metric-card">
      <span class="metric-label">Monthly average</span>
      <strong><?php echo number_format($averageOrders, 1); ?></strong>
      <span class="metric-note">Orders per month</span>
    </article>
    <article class="metric-card">
      <span class="metric-label">Busiest month</span>
      <strong><?php echo $peakMonth; ?></strong>
      <span class="metric-note"><?php echo number_format($peakOrders); ?> <?php echo $peakOrders === 1 ? 'order' : 'orders'; ?></span>
    </article>
  </section>

  <section class="chart-card" aria-labelledby="orders-chart-title">
    <div class="chart-card-heading">
      <div>
        <h3 id="orders-chart-title">Orders by month</h3>
        <p>Completed and processing orders</p>
      </div>
      <span class="chart-legend"><i aria-hidden="true"></i> Orders</span>
    </div>
    <div class="chart-canvas-wrap">
      <canvas id="ordersChart" role="img" aria-label="Bar chart showing orders by month for the last 12 months"></canvas>
    </div>
    <p id="chart-empty" class="chart-empty" hidden>No orders have been recorded in this period yet.</p>
  </section>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  const orderLabels = <?php echo json_encode($monthLabels, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>;
  const orderValues = <?php echo json_encode(array_values($ordersByMonth)); ?>;
  const chartCanvas = document.getElementById('ordersChart');

  if (orderValues.every(value => value === 0)) {
    document.getElementById('chart-empty').hidden = false;
  }

  new Chart(chartCanvas, {
    type: 'bar',
    data: {
      labels: orderLabels,
      datasets: [{
        label: 'Orders',
        data: orderValues,
        backgroundColor: context => context.dataIndex === orderValues.length - 1 ? '#087e8b' : '#b8dadd',
        hoverBackgroundColor: '#075d69',
        borderRadius: 7,
        borderSkipped: false,
        maxBarThickness: 34
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      interaction: { mode: 'index', intersect: false },
      plugins: {
        legend: { display: false },
        tooltip: {
          backgroundColor: '#102b3a',
          titleFont: { family: 'DM Sans', size: 12, weight: '600' },
          bodyFont: { family: 'DM Sans', size: 13, weight: '700' },
          padding: 12,
          cornerRadius: 8,
          displayColors: false,
          callbacks: { label: item => `${item.parsed.y} ${item.parsed.y === 1 ? 'order' : 'orders'}` }
        }
      },
      scales: {
        x: {
          grid: { display: false, drawBorder: false },
          border: { display: false },
          ticks: { color: '#71838d', maxRotation: 0, autoSkip: false, font: { family: 'DM Sans', size: 11 } }
        },
        y: {
          beginAtZero: true,
          suggestedMax: Math.max(...orderValues, 3),
          grid: { color: '#edf2f4', drawBorder: false },
          border: { display: false, dash: [3, 4] },
          ticks: { precision: 0, color: '#71838d', padding: 10, font: { family: 'DM Sans', size: 11 } }
        }
      }
    }
  });
</script>
