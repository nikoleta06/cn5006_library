-- ==================================================
-- schema.sql - Δημοτική Βιβλιοθήκη -CN5006 Cw1-
-- Εκτέλεση: phpMyAdmin --> βάση library --> SQL -- GO
-- Η βάση δημιουργείται πρώτα από το phpAdmin
-- ==================================================

SET NAMES utf8mb4;

-- Διαγραφή με αντίστροφη σειρά.Πρώτα οι πίνακες που έχουν FK,
-- αλλιώς η mysql δεν αφήνει να σβηστεί πίνακας που δείχνεται από άλλον.

DROP TABLE IF EXISTS loans;
DROP TABLE IF EXISTS reservations;
DROP TABLE IF EXISTS reservation_states;
DROP TABLE IF EXISTS books;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS roles;

-- Look up table ρόλων.
CREATE TABLE roles (
    id      TINYINT UNSIGNED NOT NULL,
    code    VARCHAR(20)      NOT NULL,
    label   VARCHAR(50)      NOT NULL,
    PRIMARY KEY(id),
    UNIQUE KEY uq_roles_code (code)       
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO roles (id, code, label) VALUES
    (1, 'member', 'Μέλος'),
    (2, 'librarian', 'Βιβλιοθηκονόμος');

CREATE TABLE users (
    id              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    username        VARCHAR(50)     NOT NULL,
    email           VARCHAR(190)    NOT NULL,
    password_hash   VARCHAR(255)    NOT NULL, 
    role_id         TINYINT UNSIGNED    NOT NULL,
    created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP NOT NULL  DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE  KEY uq_users_username (username),
    UNIQUE KEY uq_users_email (email),
    KEY idx_users_role (role_id),
    CONSTRAINT fk_users_role FOREIGN KEY (role_id)
        REFERENCES roles(id) ON UPDATE CASCADE ON DELETE RESTRICT  
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Βιβλία. Κάθε γραμμή είναι ΕΝΑ φυσικό αντίτυπο, γι' αυτό το isbn
-- δεν είναι UNIQUE: δύο αντίτυπα του ίδιου τίτλου έχουν ίδιο isbn.
CREATE TABLE books (
    id                BIGINT UNSIGNED   NOT NULL AUTO_INCREMENT,
    isbn              VARCHAR(17)       NOT NULL,
    title             VARCHAR(200)      NOT NULL,
    author            VARCHAR(150)      NOT NULL,
    publication_year  SMALLINT UNSIGNED NULL,
    created_at        TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_books_isbn (isbn),
    KEY idx_books_title (title)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Look up table: οι επιτρεπτές καταστάσεις μιας κράτησης.
CREATE TABLE reservation_states (
    code         VARCHAR(12)  NOT NULL,
    label        VARCHAR(50)  NOT NULL,
    description  VARCHAR(255) NOT NULL,
    PRIMARY KEY (code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO reservation_states (code, label, description) VALUES
    ('active',    'Ενεργή',       'Το αντίτυπο κρατείται για το μέλος'),
    ('fulfilled', 'Ολοκληρωμένη', 'Η κράτηση έγινε δανεισμός'),
    ('cancelled', 'Ακυρωμένη',    'Η κράτηση ακυρώθηκε');

-- Κρατήσεις: ποιο μέλος κράτησε ποιο αντίτυπο και σε τι κατάσταση είναι.
CREATE TABLE reservations (
    id           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id      BIGINT UNSIGNED NOT NULL,
    book_id      BIGINT UNSIGNED NOT NULL,
    state_code   VARCHAR(12)     NOT NULL DEFAULT 'active',
    reserved_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_reservations_user (user_id),
    KEY idx_reservations_book_state (book_id, state_code),
    KEY idx_reservations_state (state_code),
    CONSTRAINT fk_reservations_user FOREIGN KEY (user_id)
        REFERENCES users(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_reservations_book FOREIGN KEY (book_id)
        REFERENCES books(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_reservations_state FOREIGN KEY (state_code)
        REFERENCES reservation_states(code) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Δανεισμοί. Έχει δύο FK προς τον users: το μέλος που δανείζεται
-- και τον βιβλιοθηκονόμο που καταχωρεί τον δανεισμό.
-- reservation_id NULL = δανεισμός χωρίς κράτηση.
-- returned_at NULL    = το βιβλίο δεν έχει επιστραφεί ακόμα.
CREATE TABLE loans (
    id              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    book_id         BIGINT UNSIGNED NOT NULL,
    member_id       BIGINT UNSIGNED NOT NULL,
    librarian_id    BIGINT UNSIGNED NOT NULL,
    reservation_id  BIGINT UNSIGNED NULL,
    loaned_at       TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    due_date        DATE      NOT NULL,
    returned_at     TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (id),
    KEY idx_loans_book_returned (book_id, returned_at),
    KEY idx_loans_member (member_id),
    KEY idx_loans_librarian (librarian_id),
    KEY idx_loans_reservation (reservation_id),
    CONSTRAINT fk_loans_book FOREIGN KEY (book_id)
        REFERENCES books(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_loans_member FOREIGN KEY (member_id)
        REFERENCES users(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_loans_librarian FOREIGN KEY (librarian_id)
        REFERENCES users(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_loans_reservation FOREIGN KEY (reservation_id)
        REFERENCES reservations(id) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Δοκιμαστικά βιβλία (τα isbn είναι εικονικά).
-- Ο πρώτος τίτλος υπάρχει σε 2 αντίτυπα, δηλαδή σε 2 γραμμές.
INSERT INTO books (isbn, title, author, publication_year) VALUES
    ('978-0-00-000001-1', 'Ο Λύκος της Στέπας', 'Έρμαν Έσσε', 1927),
    ('978-0-00-000001-1', 'Ο Λύκος της Στέπας', 'Έρμαν Έσσε', 1927),
    ('978-0-00-000002-2', 'Τα Σταφύλια της Οργής', 'Τζον Στάινμπεκ', 1939),
    ('978-0-00-000003-3', 'Άκου, Ανθρωπάκο!', 'Βίλχελμ Ράιχ', 1948),
    ('978-0-00-000004-4', 'Ο Ξένος', 'Αλμπέρ Καμύ', 1942),
    ('978-0-00-000005-5', 'Έγκλημα και Τιμωρία', 'Φιόντορ Ντοστογιέφσκι', 1866);
