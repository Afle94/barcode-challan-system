# Fix Excel Export - Used Meter Not Showing (Approved Plan)

**Root Cause:** ProductsImport.php does not map 'used_meter' from Excel sheet, so DB values 0, export shows empty.

**Information Gathered:** 
- Export code correct (ProductsExport maps used_meter).
- Import skips used_meter.
- Headers have 'used_meter' column.
- Model/DB supports field.

**Files to Edit:**
- `app/Imports/ProductsImport.php` - Add constructor and mapping.
- `app/Http/Controllers/ProductController.php` - Pass column index from headers.

**Detailed Plan:**
1. In ProductController@uploadFile: Read Excel headers (row 2), find index of 'used_meter'.
2. Pass index to new ProductsImport($usedMeterCol).
3. In ProductsImport: Use $row[$this->usedMeterCol] ?? 0 in insertData.

**Steps:**
- [ ] 1. Create this TODO.md ✓
- [x] 2. Edit ProductController.php
- [x] 3. Edit ProductsImport.php 
- [ ] 4. Test import/export
- [ ] 5. Clear cache `php artisan optimize:clear`
- [ ] 6. Mark complete

**Next:** Edit files per plan.

**Test:** Upload Excel with used_meter column -> export products.xlsx -> check 'Used Meter' column has values.
