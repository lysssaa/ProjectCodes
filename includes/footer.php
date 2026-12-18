</div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>

<?php if ($tab === 'dashboard'): ?>
<script>
    new Chart(document.getElementById('loanBarChart'), {
        type: 'bar',
        data: {
            labels: <?= json_encode($months) ?>,
            datasets: [{
                label: 'Loans',
                data: <?= json_encode($monthCounts) ?>,
                backgroundColor: '#2563eb',
                borderRadius: 6,
                barThickness: 36
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } }, x: { grid: { display: false } } }
        }
    });

    new Chart(document.getElementById('availDonutChart'), {
        type: 'doughnut',
        data: {
            labels: ['Available', 'On Loan', 'Maintenance'],
            datasets: [{ data: [<?= $availEq ?>, <?= $onLoanEq ?>, <?= $maintEq ?>], backgroundColor: ['#10b981', '#2563eb', '#94a3b8'], borderWidth: 0 }]
        },
        options: { cutout: '72%', plugins: { legend: { display: false } } }
    });
</script>
<?php elseif ($tab === 'users'): ?>
<script>
    new Chart(document.getElementById('borrowerDonutChart'), {
        type: 'doughnut',
        data: {
            labels: ['Students', 'Staff'],
            datasets: [{ data: [<?= $studentCount ?>, <?= $staffCount ?>], backgroundColor: ['#2563eb', '#7c3aed'], borderWidth: 0 }]
        },
        options: { cutout: '72%', plugins: { legend: { display: false } } }
    });
</script>
<?php endif; ?>
</body>
</html>