<?php 
    /*echo "Chao cac ban", " love you";
    echo " Chao em yeu cua anh";*/
    // print "Love you"; //print tra ve gia tri la 1


    // if(print " Hienu"){
    //     echo " My baby girl";
    //     $a = 5 ;
    //     $b = "Học lập trình";
    // }

    // $bien1 = 5 ;
    // $bien_1 = 3;
    
    // echo $bien1;

    // define("Ten_BIEN", "Anh yêu An");
    // echo Ten_BIEN;

    // const pi = 3.14;
    // echo pi;

    //Kiểu dữ liệu String
    // $hien1 = 'loveu.vn';
    // $hien2 = "i";

    // echo $hien2;

    // $bien1 = 5 ;

    // var_dump($bien1);

    // $bien2 = false;

    // var_dump($bien2);
    // echo $bien2;

    // $mang = ['PHP', 0 , 'Hoc lap trinh'];
    
    // echo '<pre>';
    // print_r($mang);
    // echo '</pre>';

    // echo $mang[1];

    $a = 10;
    $b = "10";
    // echo $a ** $b;

    // $a += 2;
    // $a -= 2;
    // $a /=2 ;
    // $a %=3;
    // echo $a;

    // == là so giá trị === là so kiểu dữ liệu
    // var_dump($a === $b); // false vi khác dữ liệu
    // echo '<pre/>';
    // var_dump($a == $b); // true vì đúng giá trị
    // echo '<pre/>';
    // var_dump($a !== $b); // true vì khác dữ liệu
    // echo '<pre/>';
    // var_dump($a != $b); // false vì đúng giá trị

    //Toán tử
    // $a = true;
    // $b = false;
    // var_dump($a && $b); // false
    // var_dump($a || $b);//true
    // echo '<pre/>';

    //Toán tử tăng
    $c = 5;
    // echo ++$c; // tăng trước in sau (OUTPUT : 6)
    // echo '<pre/>';
    // echo $c++; // in trước tăng sau (OUTPUT : 6)
    // echo '<pre/>';
    // echo $c; // OUTPUT : 7

    //So sánh
    // $diemthi = 10;

    // if($diemthi >= 8){
    //     echo "HSG";
    // } else if($diemthi >=5 && $diemthi <=7){
    //     echo "HSK";
    // }else if ($diemthi >=3 && $diemthi <=4){
    //     echo "HSTB";
    // }else{
    //     echo"Học lại";
    // }

    //Toán tử 3 ngôi

    // $age=10;
    // $message = ($age >= 20) ? "Bạn đủ tuổi lái xe" : "Bạn chưa đủ tuổi lái xe";
    // echo $message;

    // $hasLicense = false;
    // echo '<pre/>';

    // if($age > 18 ){
    //     if($hasLicense){
    //         echo "Bạn có bằng lái xe";
    //     }else {
    //         echo "Bạn chưa có bằng lái xe";
    //     }
    // }else{
    //     echo "Bạn chưa đủ tuối lái xe";
    // }

    // $day = 2;
    // switch($day){
    //     case 2:
    //         echo "Hôm nay là thứ 2";
    //         break;
    //     case 3:
    //         echo "Hôm nay là thứ 3";
    //         break;
    //     case 4:
    //         echo "Hôm nay là thứ 4";
    //         break;
    //     case 5:
    //         echo "Hôm nay là thứ 5";
    //         break;
    //     case 6:
    //         echo "Hôm nay là thứ 6";
    //         break;
    //     case 7:
    //         echo "Hôm nay là thứ 7";
    //         break;
    
    //     default:
    //         echo "Hôm nay là chủ nhật";
    // }

    //for
    // for($day = 8; $day>=2; $day--){
        // switch($day){
        // case 2:
        //     echo "Hôm nay là thứ 2";
        //     break;
        // case 3:
        //     echo "Hôm nay là thứ 3";
        //     break;
        // case 4:
        //     echo "Hôm nay là thứ 4";
        //     break;
        // case 5:
        //     echo "Hôm nay là thứ 5";
        //     break;
        // case 6:
        //     echo "Hôm nay là thứ 6";
        //     break;
        // case 7:
        //     echo "Hôm nay là thứ 7";
        //     break;
    
        // default:
        //     echo "Hôm nay là chủ nhật";
        // }
        // echo "<br/>";
    // }
    // $day = 2;
    // while($day <=8){
    //     switch($day){
    //     case 2:
    //         echo "Hôm nay là thứ 2";
    //         break;
    //     case 3:
    //         echo "Hôm nay là thứ 3";
    //         break;
    //     case 4:
    //         echo "Hôm nay là thứ 4";
    //         break;
    //     case 5:
    //         echo "Hôm nay là thứ 5";
    //         break;
    //     case 6:
    //         echo "Hôm nay là thứ 6";
    //         break;
    //     case 7:
    //         echo "Hôm nay là thứ 7";
    //         break;
    
    //     default:
    //         echo "Hôm nay là chủ nhật";
    //     }
    //     echo "<br/>";
    //     ++$day;
    // }

    //do - while 
    // $day=8;
    // do {
    //     switch($day){
    //     case 2:
    //         echo "Hôm nay là thứ 2";
    //         break;
    //     case 3:
    //         echo "Hôm nay là thứ 3";
    //         break;
    //     case 4:
    //         echo "Hôm nay là thứ 4";
    //         break;
    //     case 5:
    //         echo "Hôm nay là thứ 5";
    //         break;
    //     case 6:
    //         echo "Hôm nay là thứ 6";
    //         break;
    //     case 7:
    //         echo "Hôm nay là thứ 7";
    //         break;
    
    //     default:
    //         echo "Hôm nay là chủ nhật";
    //     }
    //     echo "<br/>";
    //     $day--;
    // }while($day>8);

    //foreach
    // $array = ["PHP","ITEM","HAAN"];
    // foreach($array as $item){
    //     echo $item;
    //     echo "<br/>";
    // }

    //Hàm 
    // function getStart(){
    //     echo "Đây là tôi ";
    //     $hien=10;
    //     echo $hien;
    // }

    // getStart(); 

    // function getEnd($a , $b){
    //     $ketqua = $a + $b;
    //     echo $ketqua;
    // }
    // echo "<br/>";
    // getEnd(3,4);
    // 
    

    //Hàm có giá trị trả về
    // function calculator(&$a, &$b){
    //     $a += 10;
    //     $b += 5;
    // }

    // $a = 3;
    // $b = 4;
    //  Tham chiếu giá trị mặc định sẽ thay đổi trong quá trình xử lý hàm
    // calculator($a,$b);
    // echo $a;

    // Hàm ẩn danh
    // $hien = function ($t){
    //     return $t;
    // };

    // echo $hien("Hoc PHO");
    
    /* Biến toàn cục và biến cục bộ
    Biến toàn cục: dùng toàn bộ ct, khai báo bên ngoài
    Biến cục bộ: dùng trong hàm hoặc 1 khối lệnh cụ thể.
    Biến static: lưu lại giá trị sau mỗi lần xử lý  */

    // $name = "i love u ";
    
    // function getAll(){

    //     $a = "Ha An ";
    //     global $name;
    //     echo $name , $a;
    // }
    
    // function getAl(){
    //     static $a = 10;
    //     ++$a;
    //     echo $a;
    // }
    // getAll();

    // getAl();
    // getAl();
    // getAl();

    //Hàm ISSET() và EMPTY();
    /* Hàm isset() để kiểm tra xem 1 biến có tồn tại hay không. Trả về kết quà là true hoặc false 
        empty() tương tự isset nhưng trả về false nếu có tồn tại
    */

    // $a =10;
    // if(isset($a)){
    //     echo "Thực hiện thao tác vì có a";
    // } else{
    //     echo "chưa có biến a";
    // }
    // echo "<br/>";
    // if(empty($a)){
    //     echo "Rỗng";
    // }else{
    //     echo "Tồn tại";
    // }

    // Include, include_one , require,  require_once: nhúng file
    // Require và require_once tương tự nhưng gặp lỗi thì dừng chương trình

    // include "./hotro.php"; // chạy đc nhiều lần , gặp lỗi - tiếp tục chạy

    // include_once "./hotro.php"; // không chạy, chỉ nhúng 1 lần duy nhất, gặp lỗi - tiếp tục chạy


    // echo"<br/>";
    // echo $hien;

    //Array
    //Mảng chỉ mục

    //$car = array('To','Vua','Nho'); // Khai báo cũ

    // $car = ['To','Vua','Nho'];

   
    // foreach($car as $item){
    //     echo $item;
    //     echo "<br/>";
    // }

    // foreach($car as $key => $value){
    //     echo $key, " ", $value;
    //     echo "<br/>";
    // }
    //Mảng kết hợp key sẽ chuỗi

    // echo "<br/>";
    // $anto = [
    //     'to' => 'e,f',
    //     'vua'=> 'c,d',
    //     'nho'=> 'a,b'
    // ];

    // foreach($anto as $key => $value){
    //     echo $key, " ", $value;
    //     echo "<br/>";
    // }
    //Mảng đa chiều
    
    // $brand =  ['T' => ['A','B'],
    //            'Y' => ['C','D'],
    //            'E' => ['F','G'],
    //            'N' => ['H','I']
    // ];

    // foreach($brand as $key => $a){
    //     echo $key, " ";
    //     foreach($a as $values){
    //         echo $values, " ";
    //     }
    //     echo "<br/>";
    // }

    // count()

    // $car = ['0','1','2'];
    // echo count($car);

    // // in_array($value, $array) kiem tra gia tri co trong mang
    // echo in_array('1', $car);

    // // array_keys and array value lay key va gia tri
    // $an = [
    //     'to ' => 'vua, nho',
    //     'be ' => 'vua, be'
    // ];

    // $keys = array_keys($an);
    // foreach ($keys as $item){
    //     echo $item;
    // }

    //sort($array) tăng dần && rsort($array) giảm dần
    // $an = [
    //      'to ' => 'vua, nho',
    //      'be ' => 'vua, be'
    // ];
    // rsort($an);
    // foreach($an as $keys => $value){
    //     echo $value;
    //     echo "<br/>";
    // }

    //array_push($array, $value) thêm phần tử vào cuối mảng
    $car = ['0','1','2','3','4','1','2','3','4'];
    // array_push($car , '3');
    // foreach($car as $item){
    //     echo $item;
    //     echo "<br/>";
    // }

    //array_pop($array) xóa phần tử cuối của mảng
    // array_pop($car);
    // foreach($car as $item){
    //     echo $item;
    //     echo "<br/>";
    // }

    //array_unshift($array, $value) thêm phần tử vào đầu mảng
    // array_shift($array) xóa phần tử đầu của mảng
    // array_unshift($car, '-1');
    // foreach($car as $item){
    //     echo $item;
    //     echo "<br/>";
    // }

    // array_shift($car);
    // foreach($car as $item){
    //     echo $item;
    //     echo "<br/>";
    // }

    //array_filters($array,"callback")
    // $result = array_filter($car, function ($ca) {
    //     return $ca % 2 == 0 && $ca != 0;
    // });

    // foreach($result as $item){
    //     echo $item;
    //     echo "<br/>";
    // }
    //array_unique($array) lọc ra các phần tử trùng lặp
    
    // $at = array_unique($car);
    // foreach($at as $items){
    //     echo $items;
    //     echo "<br/>";
    // }

    //array_merge($array1,$array2)

    $cars=['1','2','3','4','1','2','3','4'];
    $mang = array_merge($car,$cars);
    foreach($mang as $item){
        echo $item;
        echo "<br/>";
    }
    ?>
    
