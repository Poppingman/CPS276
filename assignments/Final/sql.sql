
CREATE TABLE `contacts` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `fname` varchar(250) NOT NULL DEFAULT 'no data entered',
  `lname` varchar(250) NOT NULL DEFAULT 'no data entered',
  `address` varchar(250) NOT NULL DEFAULT 'no data entered',
  `city` varchar(250) NOT NULL DEFAULT 'no data entered',
  `state` varchar(250) NOT NULL DEFAULT 'no data entered',
  `zip` varchar(250) NOT NULL DEFAULT 'no data entered',
  `phone` varchar(250) NOT NULL DEFAULT 'no data entered',
  `email` varchar(250) NOT NULL DEFAULT 'no data entered',

  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=latin1;

CREATE TABLE `admins` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `fname` varchar(250) NOT NULL,
  `lname` varchar(250) NOT NULL,
  `email` varchar(250) NOT NULL,
  `password` varchar(250) NOT NULL,
  `status` varchar(250) NOT NULL,

  PRIMARY KEY (`id`),
  UNIQUE (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=latin1;