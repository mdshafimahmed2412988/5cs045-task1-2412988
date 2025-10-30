-- create_books_table.sql
-- Author: Md Shafim Ahmed
-- Student ID: 2412988
-- 5CS045 Task 1 – Books table and sample data

CREATE TABLE IF NOT EXISTS `books` (
  `book_id` INT NOT NULL AUTO_INCREMENT,
  `book_name` VARCHAR(100) NOT NULL,
  `genre` VARCHAR(20),
  `price` FLOAT,
  `date_of_release` DATE,
  PRIMARY KEY (`book_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

INSERT INTO `books` (`book_name`, `genre`, `price`, `date_of_release`) VALUES
('Harry Potter and the Chamber of Secrets', 'Fantasy', 9.99, '2016-05-10'),
('The Hunger Games', 'Sci-Fi', 5.99, '2013-03-26'),
('Algorithms for Fun', 'Education', 12.50, '2019-11-01'),
('Mystery Manor', 'Mystery', 7.25, '2018-07-15'),
('Cooking 101', 'Lifestyle', 6.95, '2020-01-20');

