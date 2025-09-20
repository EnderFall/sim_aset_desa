#!/bin/bash

echo "Starting SIM Aset Desa Application..."
echo

echo "1. Starting Laravel development server..."
echo "Server will be available at: http://localhost:8000"
echo
echo "Default login credentials:"
echo "- Super Admin: superadmin@desa.com / password"
echo "- Admin: admin@desa.com / password"  
echo "- Staff: staff@desa.com / password"
echo "- Kepala Desa: kepaladesa@desa.com / password"
echo

php artisan serve --host=0.0.0.0 --port=8000
