-- Repair invalid customer payment term references left by admin_tester.sql import.
-- Safe to run after the import failed on customers_payment_term_type_id_foreign.

-- Inspect invalid references first.
SELECT c.id AS customer_id, c.payment_term_type_id
FROM customers c
LEFT JOIN payment_term_types p ON p.id = c.payment_term_type_id
WHERE c.payment_term_type_id IS NOT NULL
  AND p.id IS NULL
ORDER BY c.payment_term_type_id, c.id;

-- Replace broken references with NULL so the foreign key can be created.
UPDATE customers c
LEFT JOIN payment_term_types p ON p.id = c.payment_term_type_id
SET c.payment_term_type_id = NULL
WHERE c.payment_term_type_id IS NOT NULL
  AND p.id IS NULL;

-- Re-add the foreign key that failed during import.
ALTER TABLE customers
  ADD CONSTRAINT customers_payment_term_type_id_foreign
  FOREIGN KEY (payment_term_type_id)
  REFERENCES payment_term_types (id)
  ON DELETE SET NULL;
