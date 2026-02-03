<div class="energy-page-banner">
    <img src="Assets/Graphics/banner_rotation_1.jpg" alt="Energy Banner">
    <div class="banner-overlay-top"></div>
    <div class="banner-overlay-bottom"></div>
</div>

<div class="energy-content-wrapper">
    <div class="energy-main-section">

        <div class="energy-box energy-tracker-box">
            <h1>Energy Usage Tracker</h1>

            <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['log_energy'])) {
                $energy_input = floatval($_POST['energy_input']);
                $energy_output = floatval($_POST['energy_output']);
                $date = $_POST['date'];
                $user_id = $_SESSION['user_id'];

                $pdo = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
                $stmt = $pdo->prepare("INSERT INTO energy_usage (user_id, date, energy_input, energy_output) VALUES (?, ?, ?, ?)");
                $stmt->execute([$user_id, $date, $energy_input, $energy_output]);
                
                echo '<p class="success-message">Energy data saved!</p>';
            }
            ?>

            <form method="POST" action="energyusage.php">
                <div class="mb-3">
                    <label for="date" class="form-label">Date</label>
                    <input type="date" class="form-control" id="date" name="date" required>
                </div>
                
                <div class="mb-3">
                    <label for="energy_input" class="form-label">Energy Input (kWh)</label>
                    <input type="number" step="0.01" class="form-control" id="energy_input" name="energy_input" required>
                </div>
                
                <div class="mb-3">
                    <label for="energy_output" class="form-label">Energy Output (kWh)</label>
                    <input type="number" step="0.01" class="form-control" id="energy_output" name="energy_output" required>
                </div>
                
                <button type="submit" name="log_energy" class="btn btn-primary">Save Data</button>
            </form>
        </div>
    </div>

    <div class="energy-sidebar-section">

        <div class="energy-sidebar">
            <div class="sidebar-wrapper">
                <h3>Recent Inputs</h3>
                <div class="recent-entries">
                    <?php
                    if (isset($_SESSION['user_id'])) {
                        $pdo = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
                        $stmt = $pdo->prepare("SELECT date, energy_input FROM energy_usage WHERE user_id = ? ORDER BY date DESC LIMIT 5");
                        $stmt->execute([$_SESSION['user_id']]);
                        $recent_data = $stmt->fetchAll(PDO::FETCH_ASSOC);

                        if (!empty($recent_data)) {
                            $prev_input = null;
                            foreach ($recent_data as $index => $row) {
                                $current_input = $row['energy_input'];
                                $color_class = 'energy-first';
                                
                                if ($index > 0) {
                                    $prev_input = $recent_data[$index - 1]['energy_input'];
                                    if ($current_input > $prev_input) {
                                        $color_class = 'energy-higher';
                                    } elseif ($current_input == $prev_input) {
                                        $color_class = 'energy-same';
                                    } else {
                                        $color_class = 'energy-lower';
                                    }
                                }
                                
                                echo '<div class="energy-entry ' . $color_class . '">';
                                echo '<div class="energy-info">';
                                echo '<span class="energy-date">' . date('M j', strtotime($row['date'])) . '</span>';
                                echo '<span class="energy-dash"> - </span>';
                                echo '<span class="energy-value">' . $current_input . ' kWh</span>';
                                echo '</div>';
                                echo '</div>';
                            }
                        } else {
                            echo '<p class="no-data">No recent data</p>';
                        }
                    }
                    ?>
                </div>
            </div>
        </div>


        <div class="energy-chart-box">
            <div class="chart-box-wrapper">
                <h3>View Chart</h3>
                
                <form method="POST" action="energyusage.php">
                    <div class="mb-3">
                        <label for="chart_type" class="form-label">Chart Type</label>
                        <select class="form-control" id="chart_type" name="chart_type" required>
                            <option value="">Select chart type</option>
                            <option value="line">Line Chart</option>
                            <option value="bar">Bar Chart</option>
                        </select>
                    </div>
                    
                    <button type="submit" name="generate_chart" class="btn btn-primary">Show Chart</button>
                </form>

                <?php
                if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['generate_chart'])) {
                    $chart_type = $_POST['chart_type'];
                    $user_id = $_SESSION['user_id'];

                    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
                    $stmt = $pdo->prepare("SELECT date, energy_input, energy_output FROM energy_usage WHERE user_id = ? ORDER BY date ASC LIMIT 7");
                    $stmt->execute([$user_id]);
                    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    if (!empty($data)) {
                        $labels = [];
                        $input_data = [];
                        $output_data = [];

                        foreach ($data as $row) {
                            $labels[] = $row['date'];
                            $input_data[] = $row['energy_input'];
                            $output_data[] = $row['energy_output'];
                        }

                        $chart_config = [
                            'type' => $chart_type,
                            'data' => [
                                'labels' => $labels,
                                'datasets' => [
                                    [
                                        'label' => 'Energy Input',
                                        'data' => $input_data,
                                        'backgroundColor' => '#cbffa0cc',
                                        'borderColor' => '#cbffa0'
                                    ],
                                    [
                                        'label' => 'Energy Output',
                                        'data' => $output_data,
                                        'backgroundColor' => '#64c864cc',
                                        'borderColor' => '#64c864'
                                    ]
                                ]
                            ]
                        ];

                        $chart_url = 'https://quickchart.io/chart?c=' . urlencode(json_encode($chart_config));
                        
                        echo '<div class="chart-display">';
                        echo '<img src="' . $chart_url . '" alt="Energy Chart" class="energy-chart">';
                        echo '</div>';
                    } else {
                        echo '<p class="no-data">No data yet. Add some energy data first.</p>';
                    }
                }
                ?>
            </div>
        </div>

        <div class="energy-info-box">
            <div class="info-box-wrapper">
                <h3>Learn More</h3>
                <p>Discover tips and insights on sustainable energy usage and green living.</p>
                <a href="information.php" class="btn btn-primary info-btn">Explore Green Information</a>
            </div>
        </div>
    </div>
</div>