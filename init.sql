-- mysql init
-- this is practice for data warehousing without normalisation
-- oltp and olap is on the same database
-- TRANSACTION
CREATE TABLE transaksi (
    id_transaksi INT AUTO_INCREMENT PRIMARY KEY,
    tanggal DATE,
    produk VARCHAR(100),
    kota VARCHAR(100),
    jumlah INT,
    harga DECIMAL(10, 2)
);

INSERT INTO
    transaksi (tanggal, produk, kota, jumlah, harga)
VALUES
    ('2025-01-01', 'Laptop', 'Bandung', 2, 10000000),
    ('2025-01-02', 'Mouse', 'Jakarta', 5, 100000),
    ('2025-01-03', 'Keyboard', 'Bandung', 3, 200000),
    ('2025-02-01', 'Monitor', 'Semarang', 1, 3000000),
    ('2025-02-05', 'Printer', 'Jakarta', 2, 2500000);
    -- STAGING
CREATE TABLE staging_penjualan (
    tanggal DATE,
    produk VARCHAR(100),
    kota VARCHAR(100),
    jumlah INT,
    total_harga DECIMAL(10, 2)
);

-- DATA WAREHOUSE
CREATE TABLE fact_penjualan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    bulan INT,
    tahun INT,
    produk VARCHAR(100),
    kota VARCHAR(100),
    total_jumlah INT,
    total_penjualan DECIMAL(10, 2)
);