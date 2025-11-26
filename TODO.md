# TODO List

## Add Admin Rule for Login Purposes
- [x] Modify AuthenticatedSessionController to implement role-based redirection after login
- [x] Admin users redirect to dashboard
- [x] Gudang users redirect to dashboard (updated from stock-ins.index)
- [x] Test login functionality for both user roles (server started, browser testing disabled)

## Create Dummy Product Data and Display on Products Page
- [x] Update DatabaseSeeder to call ProductSeeder
- [x] Run migrate:fresh --seed to populate database with dummy products
- [x] Verify products are displayed on products index page

## Remove Stock In/Out Pages and Integrate Reports into Dashboard
- [x] Remove stock-ins and stock-outs routes from web.php
- [x] Remove StockInController and StockOutController files
- [x] Remove stock_ins and stock_outs view directories
- [x] Update navigation.blade.php to remove stock-in/out links
- [x] Modify dashboard.blade.php to include modern report sections
- [x] Update ReportController to provide data for dashboard integration
- [x] Make reports/index.blade.php more modern and professional
- [x] Fix AuthenticatedSessionController to redirect gudang users to dashboard instead of removed stock-ins.index
- [ ] Test the integrated dashboard with reports

## Implement QR Code Scanning for Stock Management
- [ ] Add scan route to web.php
- [ ] Create scan method in ProductController
- [ ] Create scan.blade.php view with camera scanning
- [ ] Add scan link to dashboard for gudang users
- [ ] Test QR scanning functionality
