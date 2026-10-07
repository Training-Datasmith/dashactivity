SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS ps_connections_page;
DROP TABLE IF EXISTS ps_connections;
DROP TABLE IF EXISTS ps_guest;
DROP TABLE IF EXISTS ps_page;
DROP TABLE IF EXISTS ps_page_type;
DROP TABLE IF EXISTS ps_cart;
DROP TABLE IF EXISTS ps_orders;
DROP TABLE IF EXISTS ps_order_state;
DROP TABLE IF EXISTS ps_order_return;
DROP TABLE IF EXISTS ps_customer;
DROP TABLE IF EXISTS ps_product_attribute;
DROP TABLE IF EXISTS ps_stock_available;
DROP TABLE IF EXISTS ps_product_shop;
DROP TABLE IF EXISTS ps_product;
DROP TABLE IF EXISTS ps_product_comment;

CREATE TABLE ps_connections (
  id_connections INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_guest INT UNSIGNED NOT NULL,
  id_page INT UNSIGNED DEFAULT NULL,
  ip_address BIGINT DEFAULT NULL,
  date_add DATETIME NOT NULL,
  http_referer VARCHAR(255) DEFAULT NULL,
  id_shop INT UNSIGNED NOT NULL DEFAULT 1,
  PRIMARY KEY (id_connections),
  KEY id_guest (id_guest),
  KEY date_add (date_add),
  KEY id_shop (id_shop)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE ps_connections_page (
  id_connections INT UNSIGNED NOT NULL,
  id_page INT UNSIGNED NOT NULL,
  time_start DATETIME NOT NULL,
  time_end DATETIME DEFAULT NULL,
  PRIMARY KEY (id_connections, id_page)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE ps_guest (
  id_guest INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_customer INT UNSIGNED DEFAULT NULL,
  PRIMARY KEY (id_guest)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE ps_page (
  id_page INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_page_type INT UNSIGNED NOT NULL,
  PRIMARY KEY (id_page)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE ps_page_type (
  id_page_type INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  PRIMARY KEY (id_page_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE ps_cart (
  id_cart INT UNSIGNED NOT NULL AUTO_INCREMENT,
  date_upd DATETIME NOT NULL,
  id_shop INT UNSIGNED NOT NULL DEFAULT 1,
  PRIMARY KEY (id_cart),
  KEY date_upd (date_upd),
  KEY id_shop (id_shop)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE ps_orders (
  id_order INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_cart INT UNSIGNED NOT NULL,
  current_state INT UNSIGNED NOT NULL,
  id_shop INT UNSIGNED NOT NULL DEFAULT 1,
  PRIMARY KEY (id_order),
  KEY id_cart (id_cart),
  KEY id_shop (id_shop)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE ps_order_state (
  id_order_state INT UNSIGNED NOT NULL AUTO_INCREMENT,
  paid TINYINT(1) NOT NULL DEFAULT 0,
  shipped TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (id_order_state)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE ps_order_return (
  id_order_return INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_order INT UNSIGNED NOT NULL,
  date_add DATETIME NOT NULL,
  PRIMARY KEY (id_order_return),
  KEY id_order (id_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE ps_customer (
  id_customer INT UNSIGNED NOT NULL AUTO_INCREMENT,
  date_add DATETIME NOT NULL,
  newsletter TINYINT(1) NOT NULL DEFAULT 0,
  newsletter_date_add DATETIME DEFAULT NULL,
  id_shop INT UNSIGNED NOT NULL DEFAULT 1,
  PRIMARY KEY (id_customer),
  KEY id_shop (id_shop)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE ps_product (
  id_product INT UNSIGNED NOT NULL AUTO_INCREMENT,
  active TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (id_product)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE ps_product_shop (
  id_product INT UNSIGNED NOT NULL,
  id_shop INT UNSIGNED NOT NULL DEFAULT 1,
  active TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (id_product, id_shop)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE ps_product_attribute (
  id_product_attribute INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_product INT UNSIGNED NOT NULL,
  PRIMARY KEY (id_product_attribute),
  KEY id_product (id_product)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE ps_stock_available (
  id_stock_available INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_product INT UNSIGNED NOT NULL,
  id_product_attribute INT UNSIGNED NOT NULL DEFAULT 0,
  id_shop INT UNSIGNED NOT NULL DEFAULT 1,
  quantity INT NOT NULL DEFAULT 0,
  PRIMARY KEY (id_stock_available),
  KEY product_shop (id_product, id_product_attribute, id_shop)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE ps_product_comment (
  id_product_comment INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_product INT UNSIGNED NOT NULL,
  deleted TINYINT(1) NOT NULL DEFAULT 0,
  date_add DATETIME NOT NULL,
  PRIMARY KEY (id_product_comment),
  KEY id_product (id_product)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

SET FOREIGN_KEY_CHECKS = 1;
