        </main>
        <footer>
            <p style="text-align: center; margin-top: 20px; color: #888;">
                &copy; <?php echo date('Y'); ?> Tugas Praktikum PL
            </p>
        </footer>
    </div>

<!-- BARU: Script untuk "Select All" Checkbox (Soal 3) -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    const selectAllCheckbox = document.getElementById('select-all');
    const rowCheckboxes = document.querySelectorAll('.row-checkbox');

    if (selectAllCheckbox && rowCheckboxes.length > 0) {
        
        selectAllCheckbox.addEventListener('click', function() {
            rowCheckboxes.forEach(function(checkbox) {
                checkbox.checked = selectAllCheckbox.checked;
            });
        });

        rowCheckboxes.forEach(function(checkbox) {
            checkbox.addEventListener('click', function() {
                if (!this.checked) {
                    selectAllCheckbox.checked = false;
                } else {
                    const allChecked = Array.from(rowCheckboxes).every(cb => cb.checked);
                    selectAllCheckbox.checked = allChecked;
                }
            });
        });
    }
});
</script>

</body>
</html>
