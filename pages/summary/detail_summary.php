<?php
require_once "../../config/koneksi.php";
require_once "../../includes/functions.php";

// Ensure user is logged in
redirect_if_not_logged_in();

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);

    // Fetch main summary data
    $query = "SELECT * FROM tb_summary_inspection_leather WHERE id_ins = '$id'";
    $result = mysqli_query($koneksi, $query);
    $summary = mysqli_fetch_assoc($result);

    if ($summary) {
?>
        <div class="table-responsive">
            <div class="table-responsive"><table class="table table-bordered">
                <tbody>
                    <tr>
                        <th style="width: 30%;">Model</th>
                        <td><?php echo htmlspecialchars($summary['model']); ?></td>
                    </tr>
                    <tr>
                        <th>Incoming Date</th>
                        <td><?php echo date('d F Y', strtotime($summary['incoming_date'])); ?></td>
                    </tr>
                    <tr>
                        <th>Inspection Date</th>
                        <td><?php echo date('d F Y', strtotime($summary['inspection_date'])); ?></td>
                    </tr>
                    <tr>
                        <th>Supplier</th>
                        <td><?php echo htmlspecialchars($summary['supplier_name']); ?></td>
                    </tr>
                    <tr>
                        <th>Material</th>
                        <td><?php echo htmlspecialchars($summary['material_name']); ?></td>
                    </tr>
                    <tr>
                        <th>Color</th>
                        <td><?php echo htmlspecialchars($summary['color']); ?></td>
                    </tr>
                    <tr>
                        <th>Quantity Incoming</th>
                        <td><?php echo number_format($summary['qty_incoming'], 2); ?></td>
                    </tr>
                    <tr>
                        <th>Quantity Inspection</th>
                        <td><?php echo number_format($summary['qty_inspection'], 2); ?></td>
                    </tr>
                    <tr>
                        <th>Percentage Release</th>
                        <td><?php echo number_format($summary['percentage_release'], 2); ?>%</td>
                    </tr>
                    <tr>
                        <th>Scratch</th>
                        <td><?php echo number_format($summary['scratch'], 2); ?></td>
                    </tr>
                    <tr>
                        <th>Loose</th>
                        <td><?php echo number_format($summary['loose'], 2); ?></td>
                    </tr>
                    <tr>
                        <th>Texture</th>
                        <td><?php echo number_format($summary['texture'], 2); ?></td>
                    </tr>
                    <tr>
                        <th>Thickness</th>
                        <td><?php echo number_format($summary['thickness'], 2); ?></td>
                    </tr>
                    <tr>
                        <th>Veins</th>
                        <td><?php echo number_format($summary['veins'], 2); ?></td>
                    </tr>
                    <tr>
                        <th>Color Inconsistent</th>
                        <td><?php echo number_format($summary['color_inconsistent'], 2); ?></td>
                    </tr>
                    <tr>
                        <th>Total Quantity Reject</th>
                        <td><?php echo number_format($summary['total_qty_reject'], 2); ?></td>
                    </tr>
                    <tr>
                        <th>Percentage Reject</th>
                        <td><?php echo number_format($summary['percentage_reject'], 2); ?>%</td>
                    </tr>
                </tbody>
            </table></div>
        </div>

<?php
    } else {
        echo '<div class="alert alert-danger">Data not found.</div>';
    }
} else {
    echo '<div class="alert alert-danger">Invalid request. No ID provided.</div>';
}
?>
