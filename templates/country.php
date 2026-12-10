<style>
.report-container {
  max-width: 900px;
  margin: 30px auto;
  font-family: "Segoe UI", Arial, sans-serif;
}

.report-title {
  text-align: center;
  font-size: 22px;
  font-weight: 600;
  margin-bottom: 15px;
  color: #333;
}

.report-container table {
  border-collapse: collapse;
  width: 100%;
  background: #fff;
  box-shadow: 0 2px 6px rgba(0,0,0,0.08);
  border-radius: 10px;
  overflow: hidden;
}

.report-container th, .report-container td {
  border: 1px solid #e3e3e3;
  padding: 10px 12px;
}

.report-container th {
  background-color: #f5f5f5;
  color: #333;
  font-weight: 600;
  text-align: left;
}

.report-container td {
  color: #333;
}

.report-container tr:nth-child(even) {
  background-color: #fafafa;
}

.report-container td.num, .report-container th.num {
  text-align: right;
}

.report-container tfoot td {
  font-weight: 600;
  background-color: #f0f0f0;
}
</style>

<?php
$qtyY = 0;
$totY = 0;
$mon = array();
$totalm= array();
$qtym= array();
$mon[] = "'".date("M Y", strtotime( date( 'Y-m-01' )." -0 months"))."'";
$monthsStart = date("Y-m", strtotime( date( 'Y-m-01' )." -0 months"));
$monthsEnd = date("Y-m-t", strtotime( date( 'Y-m-01' )." -0 months"));       
$args = array(
  'date_created' => $monthsStart.'-01...'.$monthsEnd,
  'status' => array('wc-completed','wc-processing'),
  'limit' => -1,
  'order' => 'ASC'
);
$orders = wc_get_orders($args);

$total = 0;
$qty = 0;
foreach($orders as $order) {
    $data = $order->get_data();
    $total =  $order->get_total();
    $qty = 0;
    $orderItems = $order->get_items();
    foreach ($orderItems as $orderItem) {
        $qty += $orderItem->get_quantity();
    }
    if($total > 0) {
        $totalm[$data['billing']['country']][] = $total;
        $qtym[$data['billing']['country']][] = $qty;
    }
}
?>

<div class="report-container">
  <div class="report-title">Sales Report by Country — <?php echo date("F Y"); ?></div>
  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>Country</th>
        <th class="num">Quantity</th>
        <th class="num">Total</th>
        <th class="num">%</th>
      </tr>
    </thead>
    <tbody>
      <?php 
      $dataArray = array();
      $totalP = 0; 
      foreach ($totalm as $key => $total) { 
          $country = isset(WC()->countries->countries[$key]) ? esc_html(WC()->countries->countries[$key]) : esc_html($key);
          $gquantity = array_sum($qtym[$key]);
          $gtotal = array_sum($totalm[$key]);
          $totalP += $gtotal;
          $dataArray[] = array('country'=> $country, 'quantity'=> $gquantity,'total'=>$gtotal);
      } 

      $keys = array_column($dataArray, 'total');
      array_multisort($keys, SORT_DESC, SORT_NUMERIC, $dataArray);

      $i = 1;
      foreach ($dataArray as $data) { ?>
      <tr>
        <td><?php echo $i++; ?></td>
        <td><?php echo $data['country']; ?></td>
        <td class="num"><?php echo number_format($data['quantity']); ?></td>
        <td class="num"><?php echo wc_price($data['total']); ?></td>
        <td class="num"><?php echo number_format(($data['total'] / $totalP) * 100, 2); ?>%</td>
      </tr>
      <?php } ?>
    </tbody>
    <tfoot>
      <tr>
        <td colspan="2">Total</td>
        <td class="num"><?php echo number_format(array_sum(array_column($dataArray, 'quantity'))); ?></td>
        <td class="num"><?php echo wc_price(array_sum(array_column($dataArray, 'total'))); ?></td>
        <td class="num">100%</td>
      </tr>
    </tfoot>
  </table>
</div>
