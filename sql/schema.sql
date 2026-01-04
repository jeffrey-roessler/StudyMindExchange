-- SQL-Schema für StudyMindExchange
-- MySQL 8+

CREATE TABLE IF NOT EXISTS `User` (
  `Id` INT AUTO_INCREMENT PRIMARY KEY,
  `Name` VARCHAR(64) NOT NULL,
  `PasswordHash` VARCHAR(255) NOT NULL,
  `IsBlocked` TINYINT(1) NOT NULL DEFAULT 0,
  `CreatedAt` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `LastLoggedIn` DATETIME NULL,
  UNIQUE KEY `UX_User_Name` (`Name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `Topic` (
  `Id` INT AUTO_INCREMENT PRIMARY KEY,
  `Name` VARCHAR(100) NOT NULL,
  UNIQUE KEY `UX_Topic_Name` (`Name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `Post` (
  `Id` INT AUTO_INCREMENT PRIMARY KEY,
  `UserId` INT NOT NULL,
  `Subject` VARCHAR(200) NOT NULL,
  `Text` TEXT NOT NULL,
  `TopicId` INT NOT NULL,
  `CreatedAt` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `DeletedAt` DATETIME NULL,
  CONSTRAINT `FK_Post_User` FOREIGN KEY (`UserId`) REFERENCES `User`(`Id`) ON DELETE CASCADE,
  CONSTRAINT `FK_Post_Topic` FOREIGN KEY (`TopicId`) REFERENCES `Topic`(`Id`) ON DELETE CASCADE,
  INDEX `IX_Post_TopicId` (`TopicId`),
  INDEX `IX_Post_UserId` (`UserId`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `Comment` (
  `Id` INT AUTO_INCREMENT PRIMARY KEY,
  `UserId` INT NOT NULL,
  `PostId` INT NOT NULL,
  `Text` TEXT NOT NULL,
  `CreatedAt` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `DeletedAt` DATETIME NULL,
  CONSTRAINT `FK_Comment_User` FOREIGN KEY (`UserId`) REFERENCES `User`(`Id`) ON DELETE CASCADE,
  CONSTRAINT `FK_Comment_Post` FOREIGN KEY (`PostId`) REFERENCES `Post`(`Id`) ON DELETE CASCADE,
  INDEX `IX_Comment_PostId` (`PostId`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `PostLike` (
  `UserId` INT NOT NULL,
  `PostId` INT NOT NULL,
  PRIMARY KEY (`UserId`, `PostId`),
  CONSTRAINT `FK_PostLike_User` FOREIGN KEY (`UserId`) REFERENCES `User`(`Id`) ON DELETE CASCADE,
  CONSTRAINT `FK_PostLike_Post` FOREIGN KEY (`PostId`) REFERENCES `Post`(`Id`) ON DELETE CASCADE,
  INDEX `IX_PostLike_PostId` (`PostId`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `CommentLike` (
  `UserId` INT NOT NULL,
  `CommentId` INT NOT NULL,
  PRIMARY KEY (`UserId`, `CommentId`),
  CONSTRAINT `FK_CommentLike_User` FOREIGN KEY (`UserId`) REFERENCES `User`(`Id`) ON DELETE CASCADE,
  CONSTRAINT `FK_CommentLike_Comment` FOREIGN KEY (`CommentId`) REFERENCES `Comment`(`Id`) ON DELETE CASCADE,
  INDEX `IX_CommentLike_CommentId` (`CommentId`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `CommentReport` (
  `UserId` INT NOT NULL,
  `CommentId` INT NOT NULL,
  `CreatedAt` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`UserId`, `CommentId`),
  CONSTRAINT `FK_CommentReport_User` FOREIGN KEY (`UserId`) REFERENCES `User`(`Id`) ON DELETE CASCADE,
  CONSTRAINT `FK_CommentReport_Comment` FOREIGN KEY (`CommentId`) REFERENCES `Comment`(`Id`) ON DELETE CASCADE,
  INDEX `IX_CommentReport_CommentId` (`CommentId`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Beispielthemen
INSERT INTO `Topic` (`Name`) VALUES ('Allgemein') ON DUPLICATE KEY UPDATE `Name` = VALUES(`Name`);
INSERT INTO `Topic` (`Name`) VALUES ('Programmieren') ON DUPLICATE KEY UPDATE `Name` = VALUES(`Name`);
INSERT INTO `Topic` (`Name`) VALUES ('Prüfungsvorbereitung') ON DUPLICATE KEY UPDATE `Name` = VALUES(`Name`);
