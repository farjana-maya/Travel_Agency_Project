CREATE TABLE `users` (
  `id` INT(10) NOT NULL AUTO_INCREMENT,
  `user_name` VARCHAR(100) NOT NULL,
  `f_name` VARCHAR(100) NOT NULL,
  `l_name` VARCHAR(100) NOT NULL,
  `contact` VARCHAR(20) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT current_timestamp(),
  `user_email` VARCHAR(100) NOT NULL,
  `user_pass` VARCHAR(255) NOT NULL,
  `gender` ENUM('male','female','others') NOT NULL,
  `user_img` VARCHAR(255) DEFAULT NULL,
  `tokenCode` VARCHAR(300) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;




# Name  Type  Collation Attributes  Null  Default Comments  Extra Action
  1 id Primary  int(11)     No  None    AUTO_INCREMENT  Change Change Drop Drop 
  2 user_id int(11)     Yes NULL      Change Change Drop Drop 
  3 package_id Index  int(10)   UNSIGNED  Yes NULL      Change Change Drop Drop 
  4 message text  utf8mb4_general_ci    Yes NULL      Change Change Drop Drop 
  5 is_read tinyint(1)      Yes 0     Change Change Drop Drop 
  6 created_at  datetime  