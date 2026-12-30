-- MySQL 8 / MariaDB. Pehle apna database select karein, phir ise import karein.
CREATE TABLE IF NOT EXISTS enquiries (
  id         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(120) NOT NULL,
  mobile     VARCHAR(20)  NOT NULL,
  email      VARCHAR(190) NOT NULL,
  loan_type  VARCHAR(40)  NOT NULL,
  amount     VARCHAR(30)  NOT NULL,
  city       VARCHAR(80)  NOT NULL,
  message    TEXT,
  status     ENUM('new','contacted','closed') NOT NULL DEFAULT 'new',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) DEFAULT CHARSET=utf8mb4;

-- History copy: badalne ya delete hone se pehle purani row yahan save hoti hai.
CREATE TABLE IF NOT EXISTS enquiries_backup (
  backup_id    BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  action       ENUM('update','delete') NOT NULL,
  backed_up_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  enquiry_id   BIGINT UNSIGNED NOT NULL,
  name VARCHAR(120), mobile VARCHAR(20), email VARCHAR(190),
  loan_type VARCHAR(40), amount VARCHAR(30), city VARCHAR(80),
  message TEXT, status VARCHAR(20), created_at DATETIME
) DEFAULT CHARSET=utf8mb4;

DROP TRIGGER IF EXISTS enquiries_before_update;
CREATE TRIGGER enquiries_before_update BEFORE UPDATE ON enquiries FOR EACH ROW
  INSERT INTO enquiries_backup (action, enquiry_id, name, mobile, email, loan_type, amount, city, message, status, created_at)
  VALUES ('update', OLD.id, OLD.name, OLD.mobile, OLD.email, OLD.loan_type, OLD.amount, OLD.city, OLD.message, OLD.status, OLD.created_at);

DROP TRIGGER IF EXISTS enquiries_before_delete;
CREATE TRIGGER enquiries_before_delete BEFORE DELETE ON enquiries FOR EACH ROW
  INSERT INTO enquiries_backup (action, enquiry_id, name, mobile, email, loan_type, amount, city, message, status, created_at)
  VALUES ('delete', OLD.id, OLD.name, OLD.mobile, OLD.email, OLD.loan_type, OLD.amount, OLD.city, OLD.message, OLD.status, OLD.created_at);
