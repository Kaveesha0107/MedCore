-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 08, 2024 at 08:02 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `med core`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_ID` int(10) NOT NULL,
  `user_ID` int(10) NOT NULL,
  `fname` varchar(15) NOT NULL,
  `lastname` varchar(15) NOT NULL,
  `phone` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_ID`, `user_ID`, `fname`, `lastname`, `phone`) VALUES
(1, 1, 'Dinusha', 'Sampath', 775318707);

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `appoint_ID` int(10) NOT NULL,
  `user_ID` int(10) NOT NULL,
  `session_ID` int(10) NOT NULL,
  `status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`appoint_ID`, `user_ID`, `session_ID`, `status`) VALUES
(1, 2, 3, 'open'),
(2, 2, 6, 'open');

-- --------------------------------------------------------

--
-- Table structure for table `contactus`
--

CREATE TABLE `contactus` (
  `requestID` int(10) NOT NULL,
  `email` varchar(50) NOT NULL,
  `name` varchar(50) NOT NULL,
  `message` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contactus`
--

INSERT INTO `contactus` (`requestID`, `email`, `name`, `message`) VALUES
(1, 'guest@gmail.com', 'Kavindu Lakshan', 'I love this web application.');

-- --------------------------------------------------------

--
-- Table structure for table `dietitians`
--

CREATE TABLE `dietitians` (
  `Dietitian_ID` int(10) NOT NULL,
  `user_ID` int(10) NOT NULL,
  `Dietitian_Name` varchar(20) NOT NULL,
  `Phone_No` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dietitians`
--

INSERT INTO `dietitians` (`Dietitian_ID`, `user_ID`, `Dietitian_Name`, `Phone_No`) VALUES
(1, 6, 'Kaweesha Gimhani', 761620836),
(2, 7, 'Kaweesha Muthunilmin', 717635318);

-- --------------------------------------------------------

--
-- Table structure for table `dietplan`
--

CREATE TABLE `dietplan` (
  `planID` int(10) NOT NULL,
  `Dietitian_ID` int(10) DEFAULT NULL,
  `planName` varchar(100) NOT NULL,
  `calorieCount` int(10) NOT NULL,
  `micronutrient` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dietplan`
--

INSERT INTO `dietplan` (`planID`, `Dietitian_ID`, `planName`, `calorieCount`, `micronutrient`) VALUES
(1, NULL, 'Weight gain Diet Plan', 10000, 'Protein: 560–700 grams , Carbohydrates: 1,050–1,260 grams , Fats: 420–560 grams'),
(2, NULL, 'Weight Loss Diet Plan', 5000, 'Protein: 350-500 grams , Carbohydrates: 700–1000 grams , Fats: 420–560 grams'),
(3, 1, 'Maintenance Plan', 10500, 'Protein: 560–700 grams , Carbohydrates: 1,050–1,260 grams , Fats: 420–560 grams');

-- --------------------------------------------------------

--
-- Table structure for table `dietplan_patient`
--

CREATE TABLE `dietplan_patient` (
  `ID` int(10) NOT NULL,
  `user_ID` int(10) NOT NULL,
  `planID` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dietplan_patient`
--

INSERT INTO `dietplan_patient` (`ID`, `user_ID`, `planID`) VALUES
(1, 2, 2);

-- --------------------------------------------------------

--
-- Table structure for table `doctor`
--

CREATE TABLE `doctor` (
  `Doctor_ID` int(10) NOT NULL,
  `user_ID` int(10) NOT NULL,
  `Doctor_Name` varchar(20) NOT NULL,
  `Specialization` varchar(20) NOT NULL,
  `Phone_No` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctor`
--

INSERT INTO `doctor` (`Doctor_ID`, `user_ID`, `Doctor_Name`, `Specialization`, `Phone_No`) VALUES
(1, 4, 'Amaya Perera', 'Hematology', 717466262),
(2, 5, 'Hiruni Devindi', 'Dermatology', 717456262);

-- --------------------------------------------------------

--
-- Table structure for table `meal`
--

CREATE TABLE `meal` (
  `mealID` int(10) NOT NULL,
  `planID` int(10) NOT NULL,
  `day` varchar(50) NOT NULL,
  `type` varchar(50) NOT NULL,
  `ingredients` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `meal`
--

INSERT INTO `meal` (`mealID`, `planID`, `day`, `type`, `ingredients`) VALUES
(1, 1, 'monday', 'Breakfast', 'Scrambled eggs with spinach:\r\n2 eggs (140 kcal)\r\n1 tsp olive oil (40 kcal)\r\n1 cup spinach (10 kcal)\r\n1 slice whole-grain toast (70 kcal)\r\n1 tbsp peanut butter (90 kcal)\r\n1 small banana (100 kcal)\r\n'),
(2, 1, 'monday', 'Lunch', 'Turkey and avocado sandwich on whole-grain bread:\r\n3 oz turkey breast (90 kcal)\r\n2 slices whole-grain bread (160 kcal)\r\n¼ avocado (60 kcal)\r\nLettuce, tomato (20 kcal)\r\n1 tbsp hummus (50 kcal)\r\n'),
(3, 1, 'monday', 'Dinner', 'Grilled salmon (3 oz) (180 kcal)\r\nSteamed quinoa (½ cup) (90 kcal)\r\n1 cup roasted Brussels sprouts (60 kcal)\r\n1 tsp olive oil (40 kcal)'),
(4, 1, 'monday', 'Snack', 'Grilled salmon (3 oz) (180 kcal)\r\nSteamed quinoa (½ cup) (90 kcal)\r\n1 cup roasted Brussels sprouts (60 kcal)\r\n1 tsp olive oil (40 kcal)'),
(5, 1, 'tuesday', 'Breakfast', 'Oatmeal with chia seeds and almond butter:\r\n½ cup oats (150 kcal)\r\n1 tbsp chia seeds (60 kcal)\r\n1 tbsp almond butter (90 kcal)\r\n1 small orange (60 kcal)\r\n'),
(6, 1, 'tuesday', 'Lunch', 'Lentil and vegetable soup (1 cup) (200 kcal)\r\n1 slice whole-grain bread (70 kcal)\r\n1 tbsp olive oil (90 kcal)'),
(7, 1, 'tuesday', 'Dinner', 'Grilled chicken breast (3 oz) (120 kcal)\r\n½ cup brown rice (150 kcal)\r\n1 cup roasted carrots (50 kcal)\r\n1 tsp butter (40 kcal)'),
(8, 1, 'tuesday', 'Snack', '1 small apple (70 kcal)\r\n1 string cheese, low-fat (90 kcal)'),
(9, 1, 'wednesday', 'Breakfast', 'Smoothie:\r\n1 cup unsweetened almond milk (30 kcal)\r\n½ banana (50 kcal)\r\n1 tbsp peanut butter (90 kcal)\r\n½ cup mixed berries (40 kcal)'),
(10, 1, 'wednesday', 'Lunch', 'Grilled shrimp salad:\r\n3 oz shrimp (100 kcal)\r\n1 cup mixed greens (20 kcal)\r\n1 tbsp olive oil (90 kcal)\r\n¼ avocado (60 kcal)\r\n'),
(11, 1, 'wednesday', 'Dinner', 'Grilled steak (3 oz) (210 kcal)\r\n1 cup roasted sweet potatoes (150 kcal)\r\n1 cup steamed green beans (50 kcal)\r\n1 tsp olive oil (40 kcal)\r\n'),
(12, 1, 'wednesday', 'Snack', '1 hard-boiled egg (80 kcal)'),
(13, 1, 'thursday', 'Breakfast', 'Greek yogurt parfait:\r\n1 small plain Greek yogurt (100 kcal)\r\n½ cup mixed berries (40 kcal)\r\n1 tbsp chia seeds (60 kcal)\r\n'),
(14, 1, 'thursday', 'Lunch', 'Grilled chicken wrap:\r\n3 oz chicken breast (120 kcal)\r\nWhole-grain wrap (150 kcal)\r\n¼ avocado (60 kcal)\r\nLettuce, tomato (20 kcal)\r\n1 tbsp hummus (50 kcal)\r\n'),
(15, 1, 'thursday', 'Dinner', 'Baked cod (3 oz) (100 kcal)\r\n½ cup quinoa (90 kcal)\r\n1 cup roasted broccoli (50 kcal)\r\n1 tsp olive oil (40 kcal)\r\n'),
(16, 1, 'thursday', 'Snack', '1 small orange (60 kcal)'),
(17, 1, 'friday', 'Breakfast', 'Scrambled eggs with veggies:\r\n2 eggs (140 kcal)\r\n1 tsp olive oil (40 kcal)\r\n1 cup spinach (10 kcal)\r\n1 slice whole-grain toast (70 kcal)\r\n1 tbsp almond butter (90 kcal)\r\n'),
(18, 1, 'friday', 'Lunch', 'Tuna salad sandwich on whole-grain bread:\r\n3 oz tuna (100 kcal)\r\n2 slices whole-grain bread (160 kcal)\r\n1 tbsp olive oil (90 kcal)\r\nLettuce, tomato (20 kcal)'),
(19, 1, 'friday', 'Dinner', 'Grilled turkey burger:\r\n3 oz turkey patty (160 kcal)\r\n1 whole-grain bun (150 kcal)\r\nLettuce, tomato, pickles (20 kcal)\r\n1 tsp olive oil (40 kcal)\r\n'),
(20, 1, 'friday', 'Snack', '10 cashews (90 kcal)'),
(21, 1, 'saturday', 'Breakfast', 'Oatmeal with mixed nuts:\r\n½ cup oats (150 kcal)\r\n1 tbsp peanut butter (90 kcal)\r\n10 almonds (70 kcal)\r\n1 small banana (100 kcal)\r\n'),
(22, 1, 'saturday', 'Lunch', 'Grilled chicken salad:\r\n3 oz chicken breast (120 kcal)\r\nMixed greens (20 kcal)\r\n1 tbsp olive oil (90 kcal)\r\n'),
(23, 1, 'saturday', 'Dinner', 'Baked salmon (3 oz) (180 kcal)\r\n1 cup roasted zucchini (50 kcal)\r\n½ cup brown rice (150 kcal)\r\n1 tsp olive oil (40 kcal)\r\n'),
(24, 1, 'saturday', 'Snack', '1 small Greek yogurt, plain, low-fat (100 kcal)'),
(25, 1, 'sunday', 'Breakfast', 'Smoothie:\r\n1 cup unsweetened almond milk (30 kcal)\r\n½ banana (50 kcal)\r\n1 tbsp almond butter (90 kcal)\r\n1 tbsp chia seeds (60 kcal)\r\n½ cup mixed berries (40 kcal)\r\n'),
(26, 1, 'sunday', 'Lunch', 'Grilled chicken sandwich on whole-grain bread:\r\n3 oz chicken breast (120 kcal)\r\n2 slices whole-grain bread (160 kcal)\r\n¼ avocado (60 kcal)\r\nLettuce, tomato (20 kcal)\r\n1 tbsp olive oil (90 kcal)'),
(27, 1, 'sunday', 'Dinner', 'Grilled steak (3 oz) (210 kcal)\r\n1 cup roasted sweet potatoes (150 kcal)\r\n1 cup steamed broccoli (50 kcal)\r\n1 tsp butter (40 kcal)\r\n'),
(28, 1, 'sunday', 'Snack', '1 small apple (70 kcal)'),
(29, 2, 'monday', 'Breakfast', '1 cup non-fat plain Greek yogurt\r\n1/2 cup blueberries\r\n1 tsp. honey\r\n1 1/2 Tbsp. almonds\r\n'),
(30, 2, 'monday', 'Lunch', '1 serving White Bean & Avocado Toast\r\n2 cups mixed greens dressed with 1 tsp. olive oil & 2 tsp. red-wine vinegar\r\n'),
(31, 2, 'monday', 'Dinner', '1 serving Creamy Chicken & Mushrooms\r\n1 cup Balsamic-Parmesan Roasted Cauliflower\r\n'),
(32, 2, 'monday', 'Snack', '3/4 cup raspberries'),
(33, 2, 'tuesday', 'Breakfast', 'Berry-Kefir Smoothie\r\n1/2 cup rolled oats, cooked in 1 cup low-fat milk\r\n1/3 cup raspberries, fresh or frozen Cook oats and top with raspberries, pinch of cinnamon\r\n'),
(34, 2, 'tuesday', 'Lunch', '1 serving Lemon-Roasted Vegetable Hummus Bowls'),
(35, 2, 'tuesday', 'Dinner', '1 serving Stuffed Sweet Potato with Hummus Dressing'),
(36, 2, 'tuesday', 'Snack', '1 1/2 cups sliced cucumber\r\n1 tsp. lemon juice\r\nSalt, pepper & dried dill to taste\r\nToss cucumber with lemon juice, salt, pepper and dill\r\n'),
(37, 2, 'wednesday', 'Breakfast', '1 slice whole-wheat bread, toasted\r\n1 Tbsp. peanut butter\r\n1 medium banana, sliced\r\n'),
(38, 2, 'wednesday', 'Lunch', '1 medium pear, sliced and sprinkled with cinnamon'),
(39, 2, 'wednesday', 'Dinner', '1 serving Citrus Poached Salmon with Asparagus\r\n1 cup cooked quinoa seasoned with salt and pepper to taste\r\n'),
(40, 2, 'wednesday', 'Snack', '1/2 cup raspberries'),
(41, 2, 'thursday', 'Breakfast', 'Winter Salad with Balsamic Berry Vinaigrette:\r\n1 cup non-fat plain Greek yogurt\r\n2 Tbsp. chopped walnuts\r\n1 tsp. maple syrup\r\n1 medium orange, on the side\r\n'),
(42, 2, 'thursday', 'Lunch', '1 serving Lemon-Roasted Vegetable Hummus Bowls'),
(43, 2, 'thursday', 'Dinner', '2 cups Balsamic Berry Vinaigrette Winter Salad topped with 5 oz. cooked chicken breast'),
(44, 2, 'thursday', 'Snack', '1 medium apple, sliced and sprinkled with cinnamon'),
(45, 2, 'friday', 'Breakfast', '1 cup non-fat plain Greek yogurt\r\n1/2 cup blueberries\r\n1 tsp. honey\r\n1 1/2 Tbsp. almonds\r\n'),
(46, 2, 'friday', 'Lunch', '1 serving Lemon-Roasted Vegetable Hummus Bowls'),
(47, 2, 'friday', 'Dinner', '1 serving Roasted Root Vegetables with Goat Cheese Polenta'),
(48, 2, 'friday', 'Snack', '3/4 cup raspberries\r\n1/4 cup blueberries\r\n'),
(49, 2, 'saturday', 'Breakfast', '1/2 cup rolled oats, cooked in 1 cup low-fat milk\r\n1/4 cup raspberries, fresh or frozen\r\nCook oats and top with raspberries, maple syrup and cinnamon.\r\n'),
(50, 2, 'saturday', 'Lunch', '1 serving Roasted Veggie & Quinoa Salad'),
(51, 2, 'saturday', 'Dinner', '3 1/2 cups Vegetable Weight Loss Soup'),
(52, 2, 'saturday', 'Snack', '1/4 cup blueberries\r\n2 tsp. dark chocolate chips\r\n'),
(53, 2, 'sunday', 'Breakfast', 'Baby Kale Breakfast Salad with Bacon & Egg:\r\n2 1/2 cups Baby Kale Breakfast Salad with Bacon & Egg\r\n'),
(54, 2, 'sunday', 'Lunch', '2 cups Vegetable Weight Loss Soup'),
(55, 2, 'sunday', 'Dinner', '1 serving Charred Vegetable & Chicken Pita with Garlic Mayo'),
(56, 2, 'sunday', 'Snack', '1 cup raspberries'),
(57, 3, 'monday', 'Breakfast', 'Oatmeal (1/2 cup oats) (150 kcal)\r\n1 tbsp peanut butter (90 kcal)\r\n1 tbsp chia seeds (60 kcal)\r\n1 small banana (100 kcal)\r\n'),
(58, 3, 'monday', 'Lunch', 'Grilled chicken wrap: Whole-wheat wrap (150 kcal)\r\n3 oz grilled chicken (120 kcal)\r\n¼ avocado (60 kcal)\r\nlettuce\r\n'),
(59, 3, 'monday', 'Dinner', 'Baked salmon (3 oz) (180 kcal)\r\n1 cup steamed broccoli (55 kcal)\r\n½ sweet potato (100 kcal)\r\n1 tsp olive oil (15 kcal)\r\n½ cup brown rice (150 kcal)\r\n\r\n'),
(60, 3, 'monday', 'Snack', '1 small Greek yogurt, plain (100 kcal)'),
(61, 3, 'tuesday', 'Breakfast', 'Scrambled eggs: 2 eggs (140 kcal), 1 tsp olive oil (40 kcal), spinach (10 kcal)\r\n1 slice whole-grain toast (70 kcal)\r\n1 tbsp peanut butter (90 kcal)\r\n'),
(62, 3, 'tuesday', 'Lunch', 'Grilled shrimp salad: \r\n3 oz shrimp (100 kcal)\r\nmixed greens (50 kcal)\r\n 1 tbsp olive oil (90 kcal)\r\n¼ avocado (60 kcal)\r\n'),
(63, 3, 'tuesday', 'Dinner', 'Grilled turkey burger (3 oz) (160 kcal)\r\nwhole-grain bun (150 kcal)\r\n1 cup roasted veggies (100 kcal)\r\n1 tsp olive oil (40 kcal)'),
(64, 3, 'tuesday', 'Snack', '1 boiled egg (80 kcal)'),
(65, 3, 'wednesday', 'Breakfast', 'Greek yogurt parfait:\r\n 1 small plain Greek yogurt (100 kcal)\r\n½ cup mixed berries (40 kcal)\r\n 1 tbsp chia seeds (60 kcal)\r\n 1 tbsp almond butter (90 kcal)\r\n1 small banana (100 kcal)\r\n'),
(66, 3, 'wednesday', 'Lunch', 'Lentil soup: 1 cup lentils (180 kcal)\r\nmixed veggies (50 kcal)\r\n1 slice whole-grain bread (70 kcal)\r\n'),
(67, 3, 'wednesday', 'Dinner', 'Grilled turkey burger (3 oz) (160 kcal) on a whole-wheat bun (150 kcal)\r\n1 cup roasted vegetables (100 kcal) with 1 tsp olive oil (40 kcal)\r\n'),
(68, 3, 'wednesday', 'Snack', '1 boiled egg (80 kcal)\r\n1 small cucumber (20 kcal)\r\n'),
(69, 3, 'thursday', 'Breakfast', '2 scrambled eggs (140 kcal) with spinach (10 kcal) and 1 tsp olive oil (40 kcal)\r\n1 slice whole-grain toast (70 kcal) with 1 tbsp peanut butter (90 kcal)\r\n1 small apple (50 kcal)\r\n'),
(70, 3, 'thursday', 'Lunch', 'Tuna salad: 3 oz tuna (100 kcal), 1 tbsp olive oil (90 kcal), mixed greens (50 kcal), ½ cup cooked quinoa (90 kcal), and mixed veggies (100 kcal)'),
(71, 3, 'thursday', 'Dinner', 'Baked chicken breast (3 oz) (120 kcal)\r\n½ cup brown rice (110 kcal)\r\n1 cup roasted carrots (50 kcal) with 1 tsp olive oil (40 kcal)\r\n1 small side salad with balsamic vinegar (90 kcal)\r\n'),
(72, 3, 'thursday', 'Snack', '1 small Greek yogurt, plain (100 kcal)'),
(73, 3, 'friday', 'Breakfast', 'Oatmeal (½ cup oats) (150 kcal) with 1 tbsp almond butter (90 kcal)\r\n½ small banana (50 kcal),1 tbsp chia seeds (60 kcal)\r\n'),
(74, 3, 'friday', 'Lunch', 'Grilled chicken wrap: \r\nWhole-wheat wrap (150 kcal), 3 oz grilled chicken (120 kcal)\r\n¼ avocado (60 kcal), lettuce, tomato (20 kcal)\r\n1 tbsp hummus (50 kcal)\r\n'),
(75, 3, 'friday', 'Dinner', 'Grilled salmon (3 oz) (180 kcal)\r\n½ cup quinoa (90 kcal)\r\n1 cup roasted Brussels sprouts (60 kcal) with 1 tsp olive oil (40 kcal)\r\n½ medium sweet potato (120 kcal)\r\n'),
(76, 3, 'friday', 'Snack', '1 boiled egg (80 kcal)\r\n1 small orange (20 kcal)\r\n'),
(77, 3, 'saturday', 'Breakfast', 'Scrambled eggs: 2 eggs (140 kcal), 1 tsp olive oil (40 kcal), and spinach (10 kcal)\r\n1 slice whole-grain toast (70 kcal) with 1 tbsp peanut butter (90 kcal)\r\n1 small apple (50 kcal)\r\n'),
(78, 3, 'saturday', 'Lunch', 'Lentil soup: 1 cup lentils (180 kcal), mixed veggies (50 kcal), 1 slice whole-grain bread (70 kcal), 1 tbsp olive oil (90 kcal)'),
(79, 3, 'saturday', 'Dinner', 'Lentil soup: 1 cup lentils (180 kcal), mixed veggies (50 kcal), 1 slice whole-grain bread (70 kcal), 1 tbsp olive oil (90 kcal)'),
(80, 3, 'saturday', 'Snack', '1 boiled egg (80 kcal)\r\n1 small orange (20 kcal)\r\n'),
(81, 3, 'sunday', 'Breakfast', 'Greek yogurt parfait: \r\n1 small plain Greek yogurt (100 kcal), ½ cup mixed berries (40 kcal), 1 tbsp chia seeds (60 kcal), 1 tbsp almond butter (90 kcal)\r\n1 small banana (100 kcal)\r\n'),
(82, 3, 'sunday', 'Lunch', 'Grilled shrimp salad: \r\n3 oz grilled shrimp (100 kcal), mixed greens (50 kcal), cucumber, tomato, 1 tbsp olive oil (90 kcal), and ¼ avocado (60 kcal)\r\n'),
(83, 3, 'sunday', 'Dinner', 'Baked chicken breast (3 oz) (120 kcal)\r\n½ cup brown rice (110 kcal)\r\n1 cup steamed broccoli (55 kcal) with 1 tsp olive oil (40 kcal)\r\n1 small side salad with olive oil and vinegar (90 kcal)\r\n'),
(84, 3, 'sunday', 'Snack', '1 small apple (70 kcal)\r\n10 almonds (30 kcal)\r\n');

-- --------------------------------------------------------

--
-- Table structure for table `patient`
--

CREATE TABLE `patient` (
  `patient_ID` int(10) NOT NULL,
  `user_ID` int(10) NOT NULL,
  `firstName` varchar(15) NOT NULL,
  `lastName` varchar(15) NOT NULL,
  `phone` int(10) NOT NULL,
  `Age` int(3) DEFAULT NULL,
  `Gender` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patient`
--

INSERT INTO `patient` (`patient_ID`, `user_ID`, `firstName`, `lastName`, `phone`, `Age`, `Gender`) VALUES
(1, 2, 'Dinusha', 'Sampath', 775318707, NULL, NULL),
(2, 3, 'Chathuni', 'Imalsha', 742390901, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `staffrequest`
--

CREATE TABLE `staffrequest` (
  `request_ID` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `phone` int(10) NOT NULL,
  `email` varchar(50) NOT NULL,
  `jobrole` varchar(20) NOT NULL,
  `specialization` varchar(100) DEFAULT NULL,
  `yearsofexp` int(10) NOT NULL,
  `cv` mediumblob NOT NULL,
  `cv_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staffrequest`
--

INSERT INTO `staffrequest` (`request_ID`, `name`, `phone`, `email`, `jobrole`, `specialization`, `yearsofexp`, `cv`, `cv_name`) VALUES
(1, 'Amaya Devindi', 788728691, 'amaya@doc.com', 'Doctor', 'Psychiatry', 5, 0x75706c6f6164732f416d6179612063762e706466, 'Amaya cv.pdf');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `user_ID` int(10) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`user_ID`, `email`, `password`, `role`) VALUES
(1, 'admin@medcore.com', '$2y$10$ZpE5/h45Z8mFSrriffH3Ee4wA2L1SS6f3qkwWfPqhYbyJwJHQpOjm', 'admin'),
(2, 'user1@gmail.com', '$2y$10$kv586MkIEIVp4Pw8AxXJ3.AiVewoJRrJF5FSqEFz.BCueuWVCZLrC', 'user'),
(3, 'user2@gmail.com', '$2y$10$GMef8qP.Ig3eLLqPOxfcoe6NvbMEFvHpfOuHesEHpJVFJl.CgVv4O', 'user'),
(4, 'doc1@medcore.com', '$2y$10$Eaxzg5xWyydENl44PMsScuwEW77ykSVp.SrkelVnKMrxyCbALp60a', 'doctor'),
(5, 'doc2@medcore.com', '$2y$10$1MfxzO9Z./2lfkhoT/3EtuyzKLreLCtmLlXAca5hygo6QtsWMZqke', 'doctor'),
(6, 'dietician1@medcore.com', '$2y$10$XDtqTaxd2pjSbsMoKJ97lOglXnmz5.q8Zn92nb9UQPDZuZPVa1Wgi', 'dietician'),
(7, 'dietician2@medcore.com', '$2y$10$UwNaEZOb0PlAWck0HGdQq.Dmnq30sbK/thT21n535zZiyYiSBTTtS', 'dietician');

-- --------------------------------------------------------

--
-- Table structure for table `user_goal`
--

CREATE TABLE `user_goal` (
  `goal_ID` int(10) NOT NULL,
  `user_ID` int(10) NOT NULL,
  `goal` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_goal`
--

INSERT INTO `user_goal` (`goal_ID`, `user_ID`, `goal`) VALUES
(1, 2, 80);

-- --------------------------------------------------------

--
-- Table structure for table `weightupdate`
--

CREATE TABLE `weightupdate` (
  `weight_ID` int(10) NOT NULL,
  `user_ID` int(10) NOT NULL,
  `weight` float NOT NULL,
  `week` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `weightupdate`
--

INSERT INTO `weightupdate` (`weight_ID`, `user_ID`, `weight`, `week`) VALUES
(1, 2, 100, '2024-10-08'),
(2, 2, 120, '2024-10-08'),
(3, 2, 60, '2024-10-08');

-- --------------------------------------------------------

--
-- Table structure for table `workingsessions`
--

CREATE TABLE `workingsessions` (
  `session_ID` int(10) NOT NULL,
  `Doctor_ID` int(10) DEFAULT NULL,
  `date` date NOT NULL,
  `startTime` time NOT NULL,
  `endTime` time NOT NULL,
  `location` varchar(100) NOT NULL,
  `status` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `workingsessions`
--

INSERT INTO `workingsessions` (`session_ID`, `Doctor_ID`, `date`, `startTime`, `endTime`, `location`, `status`) VALUES
(1, 1, '2024-10-10', '08:00:00', '08:30:00', 'Digayu Hospital', 'open'),
(2, 1, '2024-10-10', '08:30:00', '09:00:00', 'Digayu Hospital', 'open'),
(3, 1, '2024-10-10', '09:00:00', '09:30:00', 'Digayu Hospital', 'booked'),
(4, 1, '2024-10-11', '08:00:00', '09:00:00', 'Hemas Hospital', 'open'),
(5, 2, '2024-10-09', '10:00:00', '10:30:00', 'Hemas Hospital', 'open'),
(6, 2, '2024-10-09', '11:00:00', '11:30:00', 'Hemas Hospital', 'booked');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_ID`),
  ADD KEY `fk_admin` (`user_ID`);

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`appoint_ID`),
  ADD KEY `fk_appointmentuser` (`user_ID`),
  ADD KEY `fk_appointmentsession` (`session_ID`);

--
-- Indexes for table `contactus`
--
ALTER TABLE `contactus`
  ADD PRIMARY KEY (`requestID`);

--
-- Indexes for table `dietitians`
--
ALTER TABLE `dietitians`
  ADD PRIMARY KEY (`Dietitian_ID`),
  ADD KEY `fk_dieticianuser` (`user_ID`);

--
-- Indexes for table `dietplan`
--
ALTER TABLE `dietplan`
  ADD PRIMARY KEY (`planID`),
  ADD KEY `fk_dieticiandietplan` (`Dietitian_ID`);

--
-- Indexes for table `dietplan_patient`
--
ALTER TABLE `dietplan_patient`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `fk_du` (`user_ID`),
  ADD KEY `fk_dp` (`planID`);

--
-- Indexes for table `doctor`
--
ALTER TABLE `doctor`
  ADD PRIMARY KEY (`Doctor_ID`),
  ADD KEY `fk_doctoruser` (`user_ID`);

--
-- Indexes for table `meal`
--
ALTER TABLE `meal`
  ADD PRIMARY KEY (`mealID`),
  ADD KEY `FK_meal_dietplan` (`planID`);

--
-- Indexes for table `patient`
--
ALTER TABLE `patient`
  ADD PRIMARY KEY (`patient_ID`),
  ADD KEY `user_ID` (`user_ID`);

--
-- Indexes for table `staffrequest`
--
ALTER TABLE `staffrequest`
  ADD PRIMARY KEY (`request_ID`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_ID`);

--
-- Indexes for table `user_goal`
--
ALTER TABLE `user_goal`
  ADD PRIMARY KEY (`goal_ID`),
  ADD KEY `fk_goaluser` (`user_ID`);

--
-- Indexes for table `weightupdate`
--
ALTER TABLE `weightupdate`
  ADD PRIMARY KEY (`weight_ID`),
  ADD KEY `fk_weightuser` (`user_ID`);

--
-- Indexes for table `workingsessions`
--
ALTER TABLE `workingsessions`
  ADD PRIMARY KEY (`session_ID`),
  ADD KEY `fk_doctorsession` (`Doctor_ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `appoint_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `contactus`
--
ALTER TABLE `contactus`
  MODIFY `requestID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `dietitians`
--
ALTER TABLE `dietitians`
  MODIFY `Dietitian_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `dietplan`
--
ALTER TABLE `dietplan`
  MODIFY `planID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `dietplan_patient`
--
ALTER TABLE `dietplan_patient`
  MODIFY `ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `doctor`
--
ALTER TABLE `doctor`
  MODIFY `Doctor_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `meal`
--
ALTER TABLE `meal`
  MODIFY `mealID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=85;

--
-- AUTO_INCREMENT for table `patient`
--
ALTER TABLE `patient`
  MODIFY `patient_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `staffrequest`
--
ALTER TABLE `staffrequest`
  MODIFY `request_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `user_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `user_goal`
--
ALTER TABLE `user_goal`
  MODIFY `goal_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `weightupdate`
--
ALTER TABLE `weightupdate`
  MODIFY `weight_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `workingsessions`
--
ALTER TABLE `workingsessions`
  MODIFY `session_ID` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admin`
--
ALTER TABLE `admin`
  ADD CONSTRAINT `fk_admin` FOREIGN KEY (`user_ID`) REFERENCES `user` (`user_ID`);

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `fk_appointmentsession` FOREIGN KEY (`session_ID`) REFERENCES `workingsessions` (`session_ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_appointmentuser` FOREIGN KEY (`user_ID`) REFERENCES `user` (`user_ID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `dietitians`
--
ALTER TABLE `dietitians`
  ADD CONSTRAINT `fk_dieticianuser` FOREIGN KEY (`user_ID`) REFERENCES `user` (`user_ID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `dietplan`
--
ALTER TABLE `dietplan`
  ADD CONSTRAINT `fk_dieticiandietplan` FOREIGN KEY (`Dietitian_ID`) REFERENCES `dietitians` (`Dietitian_ID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `dietplan_patient`
--
ALTER TABLE `dietplan_patient`
  ADD CONSTRAINT `fk_dp` FOREIGN KEY (`planID`) REFERENCES `dietplan` (`planID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_du` FOREIGN KEY (`user_ID`) REFERENCES `user` (`user_ID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `doctor`
--
ALTER TABLE `doctor`
  ADD CONSTRAINT `fk_doctoruser` FOREIGN KEY (`user_ID`) REFERENCES `user` (`user_ID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `meal`
--
ALTER TABLE `meal`
  ADD CONSTRAINT `FK_meal_dietplan` FOREIGN KEY (`planID`) REFERENCES `dietplan` (`planID`) ON DELETE CASCADE;

--
-- Constraints for table `patient`
--
ALTER TABLE `patient`
  ADD CONSTRAINT `patient_user` FOREIGN KEY (`user_ID`) REFERENCES `user` (`user_ID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `user_goal`
--
ALTER TABLE `user_goal`
  ADD CONSTRAINT `fk_goaluser` FOREIGN KEY (`user_ID`) REFERENCES `user` (`user_ID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `weightupdate`
--
ALTER TABLE `weightupdate`
  ADD CONSTRAINT `fk_weightuser` FOREIGN KEY (`user_ID`) REFERENCES `user` (`user_ID`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `workingsessions`
--
ALTER TABLE `workingsessions`
  ADD CONSTRAINT `fk_doctorsession` FOREIGN KEY (`Doctor_ID`) REFERENCES `doctor` (`Doctor_ID`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
