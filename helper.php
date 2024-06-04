<?php


// function doesRandomHexExist($hex){
//     global $wpdb;
//     $gallery_table = $wpdb->prefix . "gallery_5cript";
//     $query = $wpdb->get_results( " SELECT `match_id` FROM `$gallery_table` WHERE `shortcode` LIKE '".$hex."' " , OBJECT);
//     return (count((array)$query)) ? true : false;
// }

// function randomHexGenerator($numberOfDigits){
// 	$outputCode = array();
// 	for($index = 0 ; $index < $numberOfDigits ; $index++){ //iterate n-input times
// 		//8 OR MORE DIGITS
// 		if($numberOfDigits >= 8){  
// 			if(in_array($index, [1, 2])){
// 				$value = random_int(10,15); //force to be letter for the 2nd 3rd
// 			}else{
// 				$value = random_int(0,15); //hex 0-9
// 			}
// 		}else{
//             $value = random_int(0,15); //hex 0-9
//         }
// 		//hex 10-15 aka a-f
// 		if($value > 9){
// 			switch ($value) {
// 				case 10:
// 					$value = 'a';
// 					break;
// 				case 11:
// 					$value = 'b';
// 					break;
// 				case 12:
// 					$value = 'c';
// 					break;
// 				case 13:
// 					$value = 'd';
// 					break;
// 				case 14:
// 					$value = 'e';
// 					break;
// 				case 15:
// 					$value = 'f';
// 					break;
// 			}
// 		}
// 		array_push($outputCode, strval($value)); //MAKE STRING AND PUSH TO ARRAY
// 	}
// 	$outputCode = implode('', $outputCode); //JOIN ARRAY AND RETURN
// 	return $outputCode;
// }