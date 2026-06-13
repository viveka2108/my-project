<?php

namespace App\Support;

class ErpData
{
    public static function seedSessionData(): void
    {
        if (!session()->has('grn_entries')) {
            session([
                'grn_entries' => [
                    [
                        'id' => 101,
                        'date' => '2026-05-18',
                        'lot_no' => 'GTRN-103',
                        'supplier' => 'Nattathi Shell Suppliers',
                        'vehicle_no' => 'TN-69-AU-2451',
                        'raw_weight' => 1000.0,
                        'underboiled_weight' => 100.0,
                        'net_weight' => 900.0,
                        're_rotation_used' => 0.0,
                    ],
                    [
                        'id' => 102,
                        'date' => '2026-05-19',
                        'lot_no' => 'UTRN-104',
                        'supplier' => 'Sawyerpuram Agro Fuels',
                        'vehicle_no' => 'TN-69-BQ-3117',
                        'raw_weight' => 1000.0,
                        'underboiled_weight' => 90.0,
                        'net_weight' => 910.0,
                        're_rotation_used' => 100.0,
                    ],
                    [
                        'id' => 103,
                        'date' => '2026-05-20',
                        'lot_no' => 'GTRN-105',
                        'supplier' => 'Tuticorin Coconut Traders',
                        'vehicle_no' => 'TN-69-CM-4012',
                        'raw_weight' => 1100.0,
                        'underboiled_weight' => 110.0,
                        'net_weight' => 990.0,
                        're_rotation_used' => 90.0,
                    ],
                ],
                're_rotation_balance' => 110.0,
            ]);
        }

        if (!session()->has('kiln_logs')) {
            session([
                'kiln_logs' => [
                    [
                        'id' => 1,
                        'kiln_id' => 'Kiln I',
                        'date' => '2026-05-20',
                        'shift' => 'A',
                        'time' => '06:15',
                        'feed_rate_rpm' => 100.0,
                        'feed_rate_kg' => 100.0,
                        'boiler_press' => 100.0,
                        'header_press' => 100.0,
                        'kiln_press' => 95.0,
                        'damper_md' => 20.0,
                        'damper_bd' => 95.0,
                        'dscg_rate' => 280.0,
                        't1' => 695.0,
                        't2' => 898.0,
                        't3' => 791.0,
                        't4' => 752.0,
                    ],
                    [
                        'id' => 2,
                        'kiln_id' => 'Kiln I',
                        'date' => '2026-05-20',
                        'shift' => 'A',
                        'time' => '07:00',
                        'feed_rate_rpm' => 100.0,
                        'feed_rate_kg' => 100.0,
                        'boiler_press' => 100.0,
                        'header_press' => 100.0,
                        'kiln_press' => 95.0,
                        'damper_md' => 20.0,
                        'damper_bd' => 95.0,
                        'dscg_rate' => 280.0,
                        't1' => 703.0,
                        't2' => 905.0,
                        't3' => 794.0,
                        't4' => 754.0,
                    ],
                    [
                        'id' => 3,
                        'kiln_id' => 'Kiln II',
                        'date' => '2026-05-20',
                        'shift' => 'B',
                        'time' => '14:15',
                        'feed_rate_rpm' => 100.0,
                        'feed_rate_kg' => 99.0,
                        'boiler_press' => 100.0,
                        'header_press' => 98.0,
                        'kiln_press' => 93.0,
                        'damper_md' => 18.0,
                        'damper_bd' => 94.0,
                        'dscg_rate' => 276.0,
                        't1' => 741.0,
                        't2' => 919.0,
                        't3' => 817.0,
                        't4' => 772.0,
                    ],
                ],
            ]);
        }

        if (!session()->has('kiln_feed_rows')) {
            session([
                'kiln_feed_rows' => [
                    ['id' => 1, 'date' => '2026-05-20', 'shift' => 'A', 'kiln_id' => 'Kiln V', 'lot_no' => '44', 'bag_no' => '886', 'qty' => '554-550', 'remarks' => 'Shift A feed'],
                    ['id' => 2, 'date' => '2026-05-20', 'shift' => 'A', 'kiln_id' => 'Kiln V', 'lot_no' => '44', 'bag_no' => '881', 'qty' => '501-491', 'remarks' => 'Shift A feed'],
                    ['id' => 3, 'date' => '2026-05-20', 'shift' => 'B', 'kiln_id' => 'Kiln V', 'lot_no' => 'GTRN-60', 'bag_no' => '476', 'qty' => '580-554', 'remarks' => 'Shift B feed'],
                ],
            ]);
        }

        if (!session()->has('kiln_discharge_rows')) {
            session([
                'kiln_discharge_rows' => [
                    ['id' => 1, 'date' => '2026-05-20', 'shift' => 'A', 'kiln_id' => 'Kiln V', 'bag_no' => 'A/586', 'time_in' => '06:00', 'time_out' => '08:00', 'weight' => 601, 'mbd' => 0.502, 'ctc' => 58.67, 'batch_color' => 'Yellow'],
                    ['id' => 2, 'date' => '2026-05-20', 'shift' => 'A', 'kiln_id' => 'Kiln V', 'bag_no' => 'A/587', 'time_in' => '08:00', 'time_out' => '10:00', 'weight' => 484, 'mbd' => 0.494, 'ctc' => 61.00, 'batch_color' => 'Yellow'],
                    ['id' => 3, 'date' => '2026-05-20', 'shift' => 'A', 'kiln_id' => 'Kiln V', 'bag_no' => 'A/588', 'time_in' => '10:00', 'time_out' => '12:00', 'weight' => 544, 'mbd' => 0.490, 'ctc' => 62.77, 'batch_color' => 'Yellow'],
                ],
            ]);
        }

        if (!session()->has('kiln_moisture_rows')) {
            session([
                'kiln_moisture_rows' => [
                    ['id' => 1, 'date' => '2026-05-20', 'shift' => 'A', 'sample_label' => 'I', 'time' => '09:15', 'h2o' => 19.53],
                    ['id' => 2, 'date' => '2026-05-20', 'shift' => 'A', 'sample_label' => 'II', 'time' => '11:30', 'h2o' => 15.64],
                    ['id' => 3, 'date' => '2026-05-20', 'shift' => 'B', 'sample_label' => 'III', 'time' => '16:15', 'h2o' => 17.04],
                ],
            ]);
        }

        if (!session()->has('kiln_process_parameter_rows')) {
            session([
                'kiln_process_parameter_rows' => [
                    [
                        'id' => 1,
                        'date' => '2026-05-20',
                        'kiln_id' => 'Kiln V',
                        't1_range' => '600C to 650C',
                        't2_range' => '900C to 910C',
                        't3_range' => '840C to 900C',
                        't4_range' => '790C to 800C',
                        'steam' => '20.0',
                        'feed_rate' => '11.5 kg / minute',
                        'dscg_rate' => '280 kg / rev',
                        'bag_weight' => '525 kg / bag / 2 hrs',
                        'grade_ctc' => 'First CTC',
                        'kiln_speed' => 'Standard',
                        'cooler_rotary_speed' => 'Standard',
                    ],
                ],
            ]);
        }

        if (!session()->has('kiln_operator_rows')) {
            session([
                'kiln_operator_rows' => [
                    [
                        'id' => 1,
                        'date' => '2026-05-20',
                        'shift_1' => 'Binu',
                        'shift_2' => 'P. Balu Muthu',
                        'shift_3' => 'P. Gopal Raj',
                        'incharge' => 'M. Raja',
                    ],
                ],
            ]);
        }

        if (!session()->has('kiln_day_notes')) {
            session([
                'kiln_day_notes' => [
                    ['id' => 1, 'date' => '2026-05-20', 'shift' => 'A', 'notes' => 'Steam pipe top bend and cleaning work completed.'],
                    ['id' => 2, 'date' => '2026-05-20', 'shift' => 'A', 'notes' => 'Boiler tube cleaning work completed.'],
                    ['id' => 3, 'date' => '2026-05-20', 'shift' => 'B', 'notes' => 'Bottom pipe bend and cleaning work completed.'],
                ],
            ]);
        }

        if (!session()->has('qc_tests')) {
            session([
                'qc_tests' => [
                    [
                        'id' => 1,
                        'lot_no' => 'GTRN-103',
                        'date' => '2026-05-20',
                        'bag_number' => 'E/854',
                        'tested_by' => 'Suresh',
                        'moisture_pct' => 1.09,
                        'mbd' => 550.0,
                        'ctc' => 46.56,
                        'status' => 'RE-ROTATION',
                        'signature' => 'Chemist Hold',
                    ],
                    [
                        'id' => 2,
                        'lot_no' => 'UTRN-104',
                        'date' => '2026-05-20',
                        'bag_number' => 'E/855',
                        'tested_by' => 'Sankoti',
                        'moisture_pct' => 1.12,
                        'mbd' => 546.0,
                        'ctc' => 47.70,
                        'status' => 'APPROVED',
                        'signature' => 'Palani Selvam',
                    ],
                    [
                        'id' => 3,
                        'lot_no' => 'GTRN-105',
                        'date' => '2026-05-21',
                        'bag_number' => 'E/869',
                        'tested_by' => 'Santhush',
                        'moisture_pct' => 1.02,
                        'mbd' => 550.0,
                        'ctc' => 45.98,
                        'status' => 'APPROVED',
                        'signature' => 'Palani Selvam',
                    ],
                ],
            ]);
        }

        if (!session()->has('qc_coa_entries')) {
            session([
                'qc_coa_entries' => [
                    [
                        'id' => 1,
                        'lot_no' => 'ACPL314',
                        'analysis_date' => '2026-01-02',
                        'container_number' => 'MSNU 289619-6',
                        'quantity_mt' => '11.0',
                        'product_name' => 'GAC',
                        'product_description' => 'Coconut Shell Based Granular activated carbon.',
                        'mesh_size' => '10 X 20',
                        'method' => 'ASTM',
                        'analysed_by' => 'Mr. Palani Selvam',
                        'authorised_by' => 'Authorised Signatory',
                        'spec_plus_10' => 'Max 5',
                        'result_plus_10' => 0.20,
                        'spec_10x20' => 'Min 90',
                        'result_10x20' => 99.47,
                        'spec_minus_20' => 'Max 5',
                        'result_minus_20' => 0.33,
                        'spec_moisture' => 'Max 5',
                        'result_moisture' => 3.04,
                        'spec_ad' => 'Min 550',
                        'result_ad' => 555,
                        'spec_iodine' => 'Min 900',
                        'result_iodine' => 1024,
                        'spec_ash' => 'Max 5',
                        'result_ash' => 2.44,
                        'spec_ph' => '9 - 11',
                        'result_ph' => 10.10,
                        'bag_results' => [
                            ['bag_no' => 1, 'gt10_pct' => 0.40, 'mesh_10x20_pct' => 99.30, 'lt20_pct' => 0.30, 'moisture_pct' => 3.28, 'ad_gl' => 556, 'iodine_mg' => 1018, 'ash_pct' => 2.64, 'ph' => 10.13],
                            ['bag_no' => 2, 'gt10_pct' => 0.10, 'mesh_10x20_pct' => 99.50, 'lt20_pct' => 0.40, 'moisture_pct' => 2.93, 'ad_gl' => 554, 'iodine_mg' => 1022, 'ash_pct' => 1.97, 'ph' => 10.13],
                            ['bag_no' => 3, 'gt10_pct' => 0.11, 'mesh_10x20_pct' => 99.62, 'lt20_pct' => 0.27, 'moisture_pct' => 2.59, 'ad_gl' => 552, 'iodine_mg' => 1027, 'ash_pct' => 1.54, 'ph' => 10.13],
                            ['bag_no' => 4, 'gt10_pct' => 0.10, 'mesh_10x20_pct' => 99.30, 'lt20_pct' => 0.60, 'moisture_pct' => 3.32, 'ad_gl' => 560, 'iodine_mg' => 1010, 'ash_pct' => 3.28, 'ph' => 10.13],
                            ['bag_no' => 5, 'gt10_pct' => 0.46, 'mesh_10x20_pct' => 99.26, 'lt20_pct' => 0.28, 'moisture_pct' => 2.80, 'ad_gl' => 564, 'iodine_mg' => 1009, 'ash_pct' => 0.50, 'ph' => 10.13],
                            ['bag_no' => 6, 'gt10_pct' => 0.13, 'mesh_10x20_pct' => 99.07, 'lt20_pct' => 0.80, 'moisture_pct' => 2.86, 'ad_gl' => 558, 'iodine_mg' => 1026, 'ash_pct' => 3.00, 'ph' => 10.10],
                            ['bag_no' => 7, 'gt10_pct' => 0.16, 'mesh_10x20_pct' => 99.45, 'lt20_pct' => 0.39, 'moisture_pct' => 3.69, 'ad_gl' => 553, 'iodine_mg' => 1033, 'ash_pct' => 1.65, 'ph' => 10.10],
                            ['bag_no' => 8, 'gt10_pct' => 0.29, 'mesh_10x20_pct' => 99.34, 'lt20_pct' => 0.37, 'moisture_pct' => 2.82, 'ad_gl' => 560, 'iodine_mg' => 1011, 'ash_pct' => 1.83, 'ph' => 10.10],
                            ['bag_no' => 9, 'gt10_pct' => 0.11, 'mesh_10x20_pct' => 99.77, 'lt20_pct' => 0.12, 'moisture_pct' => 3.36, 'ad_gl' => 555, 'iodine_mg' => 1021, 'ash_pct' => 3.31, 'ph' => 10.10],
                            ['bag_no' => 10, 'gt10_pct' => 0.15, 'mesh_10x20_pct' => 99.65, 'lt20_pct' => 0.20, 'moisture_pct' => 2.85, 'ad_gl' => 553, 'iodine_mg' => 1025, 'ash_pct' => 2.99, 'ph' => 10.07],
                            ['bag_no' => 11, 'gt10_pct' => 0.18, 'mesh_10x20_pct' => 99.65, 'lt20_pct' => 0.17, 'moisture_pct' => 3.01, 'ad_gl' => 551, 'iodine_mg' => 1034, 'ash_pct' => 2.93, 'ph' => 10.07],
                            ['bag_no' => 12, 'gt10_pct' => 0.28, 'mesh_10x20_pct' => 99.43, 'lt20_pct' => 0.29, 'moisture_pct' => 3.68, 'ad_gl' => 551, 'iodine_mg' => 1032, 'ash_pct' => 2.02, 'ph' => 10.07],
                            ['bag_no' => 13, 'gt10_pct' => 0.17, 'mesh_10x20_pct' => 99.64, 'lt20_pct' => 0.19, 'moisture_pct' => 3.72, 'ad_gl' => 552, 'iodine_mg' => 1036, 'ash_pct' => 2.02, 'ph' => 10.09],
                            ['bag_no' => 14, 'gt10_pct' => 0.15, 'mesh_10x20_pct' => 99.72, 'lt20_pct' => 0.13, 'moisture_pct' => 3.26, 'ad_gl' => 556, 'iodine_mg' => 1028, 'ash_pct' => 2.80, 'ph' => 10.09],
                            ['bag_no' => 15, 'gt10_pct' => 0.22, 'mesh_10x20_pct' => 99.55, 'lt20_pct' => 0.23, 'moisture_pct' => 2.43, 'ad_gl' => 551, 'iodine_mg' => 1033, 'ash_pct' => 3.66, 'ph' => 10.09],
                            ['bag_no' => 16, 'gt10_pct' => 0.11, 'mesh_10x20_pct' => 99.56, 'lt20_pct' => 0.33, 'moisture_pct' => 2.98, 'ad_gl' => 560, 'iodine_mg' => 1019, 'ash_pct' => 2.05, 'ph' => 10.09],
                            ['bag_no' => 17, 'gt10_pct' => 0.31, 'mesh_10x20_pct' => 99.29, 'lt20_pct' => 0.40, 'moisture_pct' => 2.89, 'ad_gl' => 555, 'iodine_mg' => 1025, 'ash_pct' => 1.81, 'ph' => 10.11],
                            ['bag_no' => 18, 'gt10_pct' => 0.20, 'mesh_10x20_pct' => 99.32, 'lt20_pct' => 0.48, 'moisture_pct' => 2.65, 'ad_gl' => 559, 'iodine_mg' => 1018, 'ash_pct' => 3.74, 'ph' => 10.11],
                            ['bag_no' => 19, 'gt10_pct' => 0.17, 'mesh_10x20_pct' => 99.36, 'lt20_pct' => 0.47, 'moisture_pct' => 2.91, 'ad_gl' => 553, 'iodine_mg' => 1022, 'ash_pct' => 2.05, 'ph' => 10.11],
                            ['bag_no' => 20, 'gt10_pct' => 0.27, 'mesh_10x20_pct' => 99.52, 'lt20_pct' => 0.21, 'moisture_pct' => 2.86, 'ad_gl' => 555, 'iodine_mg' => 1029, 'ash_pct' => 2.99, 'ph' => 10.11],
                        ],
                    ],
                ],
            ]);
        }

        self::upgradeCoaDemoRows();

        if (!session()->has('qc_lotwise_certificates')) {
            session([
                'qc_lotwise_certificates' => [
                    [
                        'id' => 1,
                        'lot_no' => 'ACPL314',
                        'analysis_date' => '2026-01-02',
                        'container_number' => 'MSNU 289619-6',
                        'quantity_mt' => '11.0',
                        'analysed_by' => 'Mr. Palani Selvam',
                        'authorised_by' => 'Authorised Signatory',
                        'spec_plus_10' => 'Max 5',
                        'result_plus_10' => 0.20,
                        'spec_10x20' => 'Min 90',
                        'result_10x20' => 99.47,
                        'spec_minus_20' => 'Max 5',
                        'result_minus_20' => 0.33,
                        'spec_moisture' => 'Max 5',
                        'result_moisture' => 3.04,
                        'spec_ad' => 'Min 550',
                        'result_ad' => 555,
                        'spec_iodine' => 'Min 900',
                        'result_iodine' => 1024,
                        'spec_ash' => 'Max 5',
                        'result_ash' => 2.44,
                        'spec_ph' => '9 - 11',
                        'result_ph' => 10.10,
                    ],
                ],
            ]);
        }

        if (!session()->has('destone_logs')) {
            session([
                'destone_logs' => [
                    [
                        'id' => 1,
                        'date' => '2026-05-20',
                        'kiln_id' => 'Kiln I',
                        'shift' => 'C',
                        'bag_no' => '30-457',
                        'weight' => 457.0,
                        'input' => 472.0,
                        'output' => 442.0,
                        'stones' => 30.0,
                        'sand' => 0.0,
                        'grade' => '8x10',
                        'barcode' => 'ACPL-K1-30457-200526',
                    ],
                    [
                        'id' => 2,
                        'date' => '2026-05-20',
                        'kiln_id' => 'Kiln I',
                        'shift' => 'C',
                        'bag_no' => '32-355',
                        'weight' => 355.0,
                        'input' => 370.0,
                        'output' => 330.0,
                        'stones' => 40.0,
                        'sand' => 0.0,
                        'grade' => '6x11',
                        'barcode' => 'ACPL-K1-32355-200526',
                    ],
                    [
                        'id' => 3,
                        'date' => '2026-05-20',
                        'kiln_id' => 'Kiln II',
                        'shift' => 'C',
                        'bag_no' => '936-430',
                        'weight' => 430.0,
                        'input' => 445.0,
                        'output' => 417.0,
                        'stones' => 24.0,
                        'sand' => 4.0,
                        'grade' => '10x20',
                        'barcode' => 'ACPL-K2-936430-200526',
                    ],
                ],
            ]);
        }

        if (!session()->has('destone_grade_receipts')) {
            session([
                'destone_grade_receipts' => [
                    [
                        'id' => 1,
                        'date' => '2026-05-06',
                        'kiln_id' => 'Kiln II',
                        'grade' => '6x11',
                        'bag_no' => '33',
                        'plus_6' => 1.43,
                        'size_6x8' => 45.89,
                        'size_8x10' => 34.34,
                        'size_10x12' => 15.70,
                        'size_12x14' => 1.90,
                        'minus_14' => 0.68,
                        'minus_12' => 0.00,
                        'platelet' => 6.65,
                        'total_ash' => 0.00,
                        'sand' => 0.00,
                        'ash' => 0.00,
                        'bph' => 0.00,
                        'ph' => 0.00,
                        'mc_pct' => 3.68,
                        'ad_gl' => 544.0,
                        'ctc_pct' => 36.59,
                        'chemist_name' => 'Suresh N',
                        'remarks' => 'Checked',
                    ],
                    [
                        'id' => 2,
                        'date' => '2026-05-06',
                        'kiln_id' => 'Kiln II',
                        'grade' => '6x11',
                        'bag_no' => '34',
                        'plus_6' => 4.80,
                        'size_6x8' => 59.02,
                        'size_8x10' => 22.36,
                        'size_10x12' => 10.87,
                        'size_12x14' => 2.11,
                        'minus_14' => 0.84,
                        'minus_12' => 0.00,
                        'platelet' => 7.16,
                        'total_ash' => 0.00,
                        'sand' => 0.00,
                        'ash' => 0.00,
                        'bph' => 0.00,
                        'ph' => 0.00,
                        'mc_pct' => 2.25,
                        'ad_gl' => 506.0,
                        'ctc_pct' => 43.56,
                        'chemist_name' => 'Suresh N',
                        'remarks' => 'PSD OK',
                    ],
                ],
            ]);
        }

        if (!session()->has('granulation_logs')) {
            session([
                'granulation_logs' => [
                    ['id' => 1, 'date' => '2026-05-19', 'lot_no' => 'GTRN-103', 'shift' => 'C', 'bag_no' => 46, 'weight' => 411.0, 'sample_bag_no' => 46, 'sample_time' => '23:10', 'qc_signature' => 'Suresh'],
                    ['id' => 2, 'date' => '2026-05-19', 'lot_no' => 'GTRN-103', 'shift' => 'C', 'bag_no' => 47, 'weight' => 404.0, 'sample_bag_no' => 47, 'sample_time' => '23:25', 'qc_signature' => 'Suresh'],
                    ['id' => 3, 'date' => '2026-05-19', 'lot_no' => 'GTRN-103', 'shift' => 'A', 'bag_no' => 48, 'weight' => 481.0, 'sample_bag_no' => 48, 'sample_time' => '06:20', 'qc_signature' => 'Sankoti'],
                    ['id' => 4, 'date' => '2026-05-19', 'lot_no' => 'UTRN-104', 'shift' => 'A', 'bag_no' => 49, 'weight' => 448.0, 'sample_bag_no' => 49, 'sample_time' => '06:40', 'qc_signature' => 'Sankoti'],
                ],
            ]);
        }

        if (!session()->has('dispatch_orders')) {
            session([
                'dispatch_orders' => [
                    [
                        'id' => 1,
                        'dispatch_date' => '2026-05-22',
                        'customer_name' => 'AUSBON Filtration LLC',
                        'customer_country' => 'UAE',
                        'container_number' => 'MSNU 289619-6',
                        'vessel_name' => 'MV Eastern Bay',
                        'quantity_mt' => 11.0,
                        'product_grade' => '10X20',
                        'lot_numbers' => 'ACPL314',
                        'bag_count' => 20,
                        'total_weight_kg' => 11000.0,
                        'coa_reference' => 'COA-ACPL314',
                        'dispatch_status' => 'Ready for Loading',
                    ],
                ],
            ]);
        }
    }

    private static function upgradeCoaDemoRows(): void
    {
        $rows = session('qc_coa_entries', []);

        foreach ($rows as $index => $row) {
            if (($row['lot_no'] ?? '') !== 'ACPL314' || count($row['bag_results'] ?? []) >= 20) {
                continue;
            }

            $rows[$index]['bag_results'] = [
                ['bag_no' => 1, 'gt10_pct' => 0.40, 'mesh_10x20_pct' => 99.30, 'lt20_pct' => 0.30, 'moisture_pct' => 3.28, 'ad_gl' => 556, 'iodine_mg' => 1018, 'ash_pct' => 2.64, 'ph' => 10.13],
                ['bag_no' => 2, 'gt10_pct' => 0.10, 'mesh_10x20_pct' => 99.50, 'lt20_pct' => 0.40, 'moisture_pct' => 2.93, 'ad_gl' => 554, 'iodine_mg' => 1022, 'ash_pct' => 1.97, 'ph' => 10.13],
                ['bag_no' => 3, 'gt10_pct' => 0.11, 'mesh_10x20_pct' => 99.62, 'lt20_pct' => 0.27, 'moisture_pct' => 2.59, 'ad_gl' => 552, 'iodine_mg' => 1027, 'ash_pct' => 1.54, 'ph' => 10.13],
                ['bag_no' => 4, 'gt10_pct' => 0.10, 'mesh_10x20_pct' => 99.30, 'lt20_pct' => 0.60, 'moisture_pct' => 3.32, 'ad_gl' => 560, 'iodine_mg' => 1010, 'ash_pct' => 3.28, 'ph' => 10.13],
                ['bag_no' => 5, 'gt10_pct' => 0.46, 'mesh_10x20_pct' => 99.26, 'lt20_pct' => 0.28, 'moisture_pct' => 2.80, 'ad_gl' => 564, 'iodine_mg' => 1009, 'ash_pct' => 0.50, 'ph' => 10.13],
                ['bag_no' => 6, 'gt10_pct' => 0.13, 'mesh_10x20_pct' => 99.07, 'lt20_pct' => 0.80, 'moisture_pct' => 2.86, 'ad_gl' => 558, 'iodine_mg' => 1026, 'ash_pct' => 3.00, 'ph' => 10.10],
                ['bag_no' => 7, 'gt10_pct' => 0.16, 'mesh_10x20_pct' => 99.45, 'lt20_pct' => 0.39, 'moisture_pct' => 3.69, 'ad_gl' => 553, 'iodine_mg' => 1033, 'ash_pct' => 1.65, 'ph' => 10.10],
                ['bag_no' => 8, 'gt10_pct' => 0.29, 'mesh_10x20_pct' => 99.34, 'lt20_pct' => 0.37, 'moisture_pct' => 2.82, 'ad_gl' => 560, 'iodine_mg' => 1011, 'ash_pct' => 1.83, 'ph' => 10.10],
                ['bag_no' => 9, 'gt10_pct' => 0.11, 'mesh_10x20_pct' => 99.77, 'lt20_pct' => 0.12, 'moisture_pct' => 3.36, 'ad_gl' => 555, 'iodine_mg' => 1021, 'ash_pct' => 3.31, 'ph' => 10.10],
                ['bag_no' => 10, 'gt10_pct' => 0.15, 'mesh_10x20_pct' => 99.65, 'lt20_pct' => 0.20, 'moisture_pct' => 2.85, 'ad_gl' => 553, 'iodine_mg' => 1025, 'ash_pct' => 2.99, 'ph' => 10.07],
                ['bag_no' => 11, 'gt10_pct' => 0.18, 'mesh_10x20_pct' => 99.65, 'lt20_pct' => 0.17, 'moisture_pct' => 3.01, 'ad_gl' => 551, 'iodine_mg' => 1034, 'ash_pct' => 2.93, 'ph' => 10.07],
                ['bag_no' => 12, 'gt10_pct' => 0.28, 'mesh_10x20_pct' => 99.43, 'lt20_pct' => 0.29, 'moisture_pct' => 3.68, 'ad_gl' => 551, 'iodine_mg' => 1032, 'ash_pct' => 2.02, 'ph' => 10.07],
                ['bag_no' => 13, 'gt10_pct' => 0.17, 'mesh_10x20_pct' => 99.64, 'lt20_pct' => 0.19, 'moisture_pct' => 3.72, 'ad_gl' => 552, 'iodine_mg' => 1036, 'ash_pct' => 2.02, 'ph' => 10.09],
                ['bag_no' => 14, 'gt10_pct' => 0.15, 'mesh_10x20_pct' => 99.72, 'lt20_pct' => 0.13, 'moisture_pct' => 3.26, 'ad_gl' => 556, 'iodine_mg' => 1028, 'ash_pct' => 2.80, 'ph' => 10.09],
                ['bag_no' => 15, 'gt10_pct' => 0.22, 'mesh_10x20_pct' => 99.55, 'lt20_pct' => 0.23, 'moisture_pct' => 2.43, 'ad_gl' => 551, 'iodine_mg' => 1033, 'ash_pct' => 3.66, 'ph' => 10.09],
                ['bag_no' => 16, 'gt10_pct' => 0.11, 'mesh_10x20_pct' => 99.56, 'lt20_pct' => 0.33, 'moisture_pct' => 2.98, 'ad_gl' => 560, 'iodine_mg' => 1019, 'ash_pct' => 2.05, 'ph' => 10.09],
                ['bag_no' => 17, 'gt10_pct' => 0.31, 'mesh_10x20_pct' => 99.29, 'lt20_pct' => 0.40, 'moisture_pct' => 2.89, 'ad_gl' => 555, 'iodine_mg' => 1025, 'ash_pct' => 1.81, 'ph' => 10.11],
                ['bag_no' => 18, 'gt10_pct' => 0.20, 'mesh_10x20_pct' => 99.32, 'lt20_pct' => 0.48, 'moisture_pct' => 2.65, 'ad_gl' => 559, 'iodine_mg' => 1018, 'ash_pct' => 3.74, 'ph' => 10.11],
                ['bag_no' => 19, 'gt10_pct' => 0.17, 'mesh_10x20_pct' => 99.36, 'lt20_pct' => 0.47, 'moisture_pct' => 2.91, 'ad_gl' => 553, 'iodine_mg' => 1022, 'ash_pct' => 2.05, 'ph' => 10.11],
                ['bag_no' => 20, 'gt10_pct' => 0.27, 'mesh_10x20_pct' => 99.52, 'lt20_pct' => 0.21, 'moisture_pct' => 2.86, 'ad_gl' => 555, 'iodine_mg' => 1029, 'ash_pct' => 2.99, 'ph' => 10.11],
            ];

            session(['qc_coa_entries' => $rows]);
            return;
        }
    }

    public static function modules(): array
    {
        return [
            ['name' => 'GRN', 'menu' => 'Raw Material', 'description' => 'Supplier receipt, bag-wise entry, vehicle and carry-forward stock.'],
            ['name' => 'Kiln Log', 'menu' => 'Production', 'description' => 'Kiln I / Kiln II hourly temperatures, steam and feed parameters.'],
            ['name' => 'QC Lab Test', 'menu' => 'Quality', 'description' => 'Chemist test entry, approval, out-of-spec and CoA readiness.'],
            ['name' => 'Destone', 'menu' => 'Production', 'description' => 'Stone, sand and dust separation with grade assignment.'],
            ['name' => 'Granulation', 'menu' => 'Production', 'description' => 'Bag-wise output table and sample tracking for QC.'],
            ['name' => 'Inventory', 'menu' => 'Store', 'description' => 'Grade-wise stock updated from approved bags.'],
            ['name' => 'Dispatch', 'menu' => 'Sales', 'description' => 'Customer, container, packing list and CoA release.'],
            ['name' => 'Reports', 'menu' => 'Reports', 'description' => 'Yield, quality, carry-forward and dispatch analytics.'],
        ];
    }

    public static function workflowSteps(): array
    {
        return [
            ['step' => '1', 'title' => 'GRN Entry', 'detail' => 'Receive coconut shell, capture vehicle, supplier, bag weights and auto-generate lot number.'],
            ['step' => '2', 'title' => 'Kiln Loading', 'detail' => 'Move shell to Kiln I or Kiln II and track hourly process parameters by shift.'],
            ['step' => '3', 'title' => 'Lab Test', 'detail' => 'Chemist verifies charcoal quality and flags lots for approval or re-rotation.'],
            ['step' => '4', 'title' => 'Destone & Grade', 'detail' => 'Separate stone, sand and dust, then assign 8x10, 6x11, 10x20 or other grades.'],
            ['step' => '5', 'title' => 'Granulation', 'detail' => 'Enter bag-wise output in a digital table and capture QC sample references.'],
            ['step' => '6', 'title' => 'Barcode & Stock', 'detail' => 'Print bag tags, update finished goods inventory and keep lot traceability.'],
            ['step' => '7', 'title' => 'Dispatch & CoA', 'detail' => 'Allocate container lots, generate CoA and ship finished material.'],
        ];
    }

    private static function getRowsFromModel(string $modelClass, string $sessionKey): array
    {
        try {
            $model = new $modelClass();
            if (\Schema::hasTable($model->getTable())) {
                $dbRows = $modelClass::query()->get()->map(fn($row) => $row->toArray())->all();
                if (!empty($dbRows)) {
                    return $dbRows;
                }
            }
        } catch (\Throwable $e) {}

        return session($sessionKey, []);
    }

    public static function dashboardData(): array
    {
        self::seedSessionData();

        $grns = session('grn_entries', []);
        $kilnLogs = session('kiln_logs', []);
        $qcTests = session('qc_tests', []);
        $destoneLogs = self::getRowsFromModel(\App\Models\DestoneGrading::class, 'destone_logs');
        $granulationLogs = session('granulation_logs', []);
        $dispatchOrders = session('dispatch_orders', []);

        $totalRaw = array_sum(array_column($grns, 'raw_weight'));
        $totalNet = array_sum(array_column($grns, 'net_weight'));
        $reRotation = session('re_rotation_balance', 0.0);
        $totalOutput = array_sum(array_column($destoneLogs, 'output'));
        $approvedBags = count(array_filter($qcTests, fn ($test) => $test['status'] === 'APPROVED'));
        $pendingRerotation = count(array_filter($qcTests, fn ($test) => $test['status'] === 'RE-ROTATION'));
        $granulationWeight = array_sum(array_column($granulationLogs, 'weight'));
        $dispatchWeight = array_sum(array_column($dispatchOrders, 'total_weight_kg'));
        $yield = $totalRaw > 0 ? ($totalOutput / $totalRaw) * 100 : 0.0;

        $inventory = [
            ['grade' => '8x10', 'bags' => 42, 'weight' => 16880],
            ['grade' => '6x11', 'bags' => 28, 'weight' => 11020],
            ['grade' => '10x20', 'bags' => 20, 'weight' => 11000],
            ['grade' => '4x8', 'bags' => 14, 'weight' => 5720],
        ];

        return compact(
            'grns',
            'kilnLogs',
            'qcTests',
            'destoneLogs',
            'granulationLogs',
            'dispatchOrders',
            'totalRaw',
            'totalNet',
            'reRotation',
            'totalOutput',
            'approvedBags',
            'pendingRerotation',
            'granulationWeight',
            'dispatchWeight',
            'yield',
            'inventory'
        );
    }
}
