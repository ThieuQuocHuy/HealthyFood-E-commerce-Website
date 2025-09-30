<?php 
// Kết nối database
require_once "database/config.php";

$database = new DataBase();
$db = $database->getConnection();

// Truy vấn để lấy danh mục và sản phẩm tương ứng
$query = "SELECT * FROM product ";
$stmt = $db->prepare($query);
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Nhóm sản phẩm theo timeline và day
?>
    <?php
        include ("header.php")
    ?>
    <script>
        function showMenu() {
    var img = document.getElementById("menuImage");
    if (img.style.display === "none" || img.style.display === "") {
        img.style.display = "block"; // Hiện ảnh
    } else {
        img.style.display = "none"; // Ẩn ảnh
    }
}
    </script>
    
    <main>
        <header class="site-header site-menu-header">
           <div class="container">
                <div class="row">
                    <div class="col-lg-10 col-12 mx-auto">
                        <div class="title">Kế hoạch cho bữa ăn hàng tuần</div>
                        <p class="time">24.02<span></span>28.02</p>
                        <a href="order.php" class="btn btn-primary">Đặt Ngay</a>
                    </div>
                </div>
            </div>
            <div class="overlay"></div>
        </header>
    
<section class="menu section-padding">
    <div class="container">
        <div class="row">
            <h1 class="title pb-4 mb-4">Thực đơn</h1>
            <div class="des">
                <p>Thực đơn HealthyFood là sự kết hợp tinh tế của ẩm thực Đông Tây</p>
                <p>Từng bữa ăn được thiết kế bởi bếp trưởng nhà hàng cùng đội ngũ dinh dưỡng để đảm bảo được sự cân bằng trong hương vị nhưng vẫn giữ được chất lượng ở mức cao nhất. Tất cả các món đều đảm bảo ko bột ngọt và ít đường</p><p><br></p>
                
                <div class="table-menu pb-5 mb-5">
                    <div class="d-md-flex align-items-center text-center justify-content-md-between mb-4">
                        <div class="time-week mb-3 mb-md-0 d-flex">
                            <a href="javascript:;" class="prev active">Tuần trước</a>
                            <p class="time 20250210 " data-id="20250210">17.02<span></span>21.02</p>
                            <p class="time 20250217 active" data-id="20250217">24.02<span></span>28.02</p>
                            <span></span>
                            <p class="time 20250224 " data-id="20250224">03.03<span></span>07.03</p>
                            <a href="javascript:;" class="next active">Tuần sau</a>
                        </div>
                    </div>
                    <div class="testbt">
                            <button class="btn btn-primary order-now" onclick="showMenu()">Xem Thực Đơn</button>
                            <div id="imageContainer">
                                <img id="menuImage" src="images/menu/menu.jpg" alt="Xem thực đơn">
                            </div>
                    </div><br>
                <div class="thead-menu d-none mb-3 d-md-flex flex-fill justify-content-between text-center">
                    <div class="col-menu text-danger">Ngày</div>
                    <div class="col-menu">Sáng</div>
                    <div class="col-menu">Trưa</div>
                    <div class="col-menu">Tối</div>
                </div>
                <div class="nav nav-pills d-md-none 20250210 " role="tablist">
                                            <a class="nav-link " data-toggle="pill" href="#v-pills-mon-20250210" role="tab" aria-controls="v-pills-mon-20250210" aria-selected="true">Thứ 2</a>
                                            <a class="nav-link " data-toggle="pill" href="#v-pills-tue-20250210" role="tab" aria-controls="v-pills-tue-20250210" aria-selected="true">Thứ 3</a>
                                            <a class="nav-link " data-toggle="pill" href="#v-pills-wed-20250210" role="tab" aria-controls="v-pills-wed-20250210" aria-selected="true">Thứ 4</a>
                                            <a class="nav-link " data-toggle="pill" href="#v-pills-thu-20250210" role="tab" aria-controls="v-pills-thu-20250210" aria-selected="true">Thứ 5</a>
                                            <a class="nav-link " data-toggle="pill" href="#v-pills-fri-20250210" role="tab" aria-controls="v-pills-fri-20250210" aria-selected="true">Thứ 6</a>
                                    </div>
                                <div class="nav nav-pills d-md-none 20250217 active" role="tablist">
                                            <a class="nav-link " data-toggle="pill" href="#v-pills-mon-20250217" role="tab" aria-controls="v-pills-mon-20250217" aria-selected="true">Thứ 2</a>
                                            <a class="nav-link " data-toggle="pill" href="#v-pills-tue-20250217" role="tab" aria-controls="v-pills-tue-20250217" aria-selected="true">Thứ 3</a>
                                            <a class="nav-link " data-toggle="pill" href="#v-pills-wed-20250217" role="tab" aria-controls="v-pills-wed-20250217" aria-selected="true">Thứ 4</a>
                                            <a class="nav-link " data-toggle="pill" href="#v-pills-thu-20250217" role="tab" aria-controls="v-pills-thu-20250217" aria-selected="true">Thứ 5</a>
                                            <a class="nav-link " data-toggle="pill" href="#v-pills-fri-20250217" role="tab" aria-controls="v-pills-fri-20250217" aria-selected="true">Thứ 6</a>
                                    </div>
                                <div class="nav nav-pills d-md-none 20250224 " role="tablist">
                                            <a class="nav-link " data-toggle="pill" href="#v-pills-mon-20250224" role="tab" aria-controls="v-pills-mon-20250224" aria-selected="true">Thứ 2</a>
                                            <a class="nav-link " data-toggle="pill" href="#v-pills-tue-20250224" role="tab" aria-controls="v-pills-tue-20250224" aria-selected="true">Thứ 3</a>
                                            <a class="nav-link " data-toggle="pill" href="#v-pills-wed-20250224" role="tab" aria-controls="v-pills-wed-20250224" aria-selected="true">Thứ 4</a>
                                            <a class="nav-link " data-toggle="pill" href="#v-pills-thu-20250224" role="tab" aria-controls="v-pills-thu-20250224" aria-selected="true">Thứ 5</a>
                                            <a class="nav-link " data-toggle="pill" href="#v-pills-fri-20250224" role="tab" aria-controls="v-pills-fri-20250224" aria-selected="true">Thứ 6</a>
                                    </div>
                                    <div class="tab-content" id="v-pills-tabContent">
                                    <div class="tab-item 20250210  " data-img="https://fitfood.vn/img/original/menus/menu-3-3-17387445263073.jpg">
                                <div class="tab-pane fade active show" id="v-pills-mon-20250210" role="tabpanel" aria-labelledby="v-pills-mon-tab">
                                <div class="day-menu mb-3">
                                    <div class="col-menu d-none d-md-block">
                                        <div class="date">T2<br />10.02</div>
                                    </div>
                                <div class="col-menu">
                                            <p class="d-md-none">breakfast</p>
                                            <h3>Salad Bò sốt thơm</h3>
                                            Beef Salad &amp; pineapple sauce
                                            <br>
                                            <div class="group-line">
                                                <span class="text-danger">430 Kcal | 24, 22, 31</span>
                                                <div class="stickers">
                                                    <div><img src="https://fitfood.vn/img/original/uploads/1-1729587033284.png"></div>
                                                </div>
                                            </div>


                                        </div>
                                                                            <div class="col-menu">
                                            <p class="d-md-none">lunch</p>
                                            <h3>Gà Sốt Me + Lức Tím</h3>
                                            Tamarind Chicken &amp; Purple Brown Rice
                                            <br>
                                            <div class="group-line">
                                                <span class="text-danger">513 Kcal | 40, 19, 33</span>
                                                                                                                                            </div>


                                        </div>
                                                                            <div class="col-menu">
                                            <p class="d-md-none">dinner</p>
                                            <h3>Mì ý cá sốt thì là</h3>
                                            Fish Spaghetti with Dill Sauce
                                            <br>
                                            <div class="group-line">
                                                <span class="text-danger">480 Kcal | 27, 27, 30</span>
                                                                                                                                            </div>


                                        </div>
                                                                    </div>
                                                            </div>
                            <div class="tab-pane fade" id="v-pills-tue-20250210" role="tabpanel" aria-labelledby="v-pills-tue-tab">
                                <div class="day-menu mb-3">
                                    <div class="col-menu d-none d-md-block">
                                        <div class="date">T3<br />11.02</div>
                                    </div>
                                    <div class="col-menu">
                                        <p class="d-md-none">breakfast</p>
                                        <h3>Hủ tiếu sườn kho</h3>
                                            Braised Porb Ribs Noodle Soup
                                        <br>
                                        <div class="group-line">
                                            <span class="text-danger">530 Kcal | 47, 25, 30</span>
                                        <div class="stickers">
                                            <div><img src="https://fitfood.vn/img/original/uploads/1-1729587033284.png"></div>
                                            <div><img src="https://fitfood.vn/img/original/uploads/icon-web-menu-fitfood-17307105107826.png"></div>
                                        </div>
                                        </div>
                                    </div>
                                    <div class="col-menu">
                                        <p class="d-md-none">lunch</p>
                                        <h3>Miến Tomyum Hải Sản</h3>
                                        Tomyum Seafood Glass Noodle
                                        <br>
                                        <div class="group-line">
                                            <span class="text-danger">520 Kcal | 50, 20, 35</span>
                                        <div class="stickers">
                                        <div>
                                            <img src="https://fitfood.vn/img/original/uploads/7-1730711265852.png"></div>
                                        </div>
                                        </div>
                                    </div>
                                    <div class="col-menu">
                                        <p class="d-md-none">dinner</p>
                                        <h3>Cá Nướng Teriyaki + Lức Nâu</h3>
                                        Teriyaki Grilled Fish &amp; Brown Rice
                                        <br>
                                        
                                        <div class="group-line">
                                            <span class="text-danger">493 Kcal | 40, 9, 42</span>
                                        </div>
                                        </div>
                                        </div>
                                    </div>
                            <div class="tab-pane fade" id="v-pills-wed-20250210" role="tabpanel" aria-labelledby="v-pills-wed-tab">
                                <div class="day-menu mb-3">
                                    <div class="col-menu d-none d-md-block">
                                        <div class="date">T4<br />12.02</div>
                                    </div>
                                                                            <div class="col-menu">
                                            <p class="d-md-none">breakfast</p>
                                            <h3>Bánh Mì Nâu Đút Lò</h3>
                                            Cheesy Baked Brown Bread
                                            <br>
                                            <div class="group-line">
                                                <span class="text-danger">551 Kcal | 51, 20, 28</span>
                                                                                                                                            </div>


                                        </div>
                                                                            <div class="col-menu">
                                            <p class="d-md-none">lunch</p>
                                            <h3>Phở trộn thịt bò</h3>
                                            Dry Noodle Stir Fried Beef
                                            <br>
                                            <div class="group-line">
                                                <span class="text-danger">460 Kcal | 32, 20, 38</span>
                                                                                                                                                    <div class="stickers">
                                                                                                                                                                                <div><img src="https://fitfood.vn/img/original/uploads/1-1729587033284.png"></div>
                                                                                                                                                                        </div>
                                                                                            </div>


                                        </div>
                                                                            <div class="col-menu">
                                            <p class="d-md-none">dinner</p>
                                            <h3>Gà sốt thái Khao Man Gai</h3>
                                            Thai Chicken Rice
                                            <br>
                                            <div class="group-line">
                                                <span class="text-danger">505 Kcal | 27, 28, 33</span>
                                                                                                                                            </div>


                                        </div>
                                                                    </div>
                                                            </div>
                                                                                                            <div class="tab-pane fade" id="v-pills-thu-20250210" role="tabpanel" aria-labelledby="v-pills-thu-tab">
                                <div class="day-menu mb-3">
                                    <div class="col-menu d-none d-md-block">
                                        <div class="date">T5<br />13.02</div>
                                    </div>
                                                                            <div class="col-menu">
                                            <p class="d-md-none">breakfast</p>
                                            <h3>Salad Bò Hàn Quốc</h3>
                                            Korean Beef Salad
                                            <br>
                                            <div class="group-line">
                                                <span class="text-danger">401 Kcal | 18, 20, 32</span>
                                                                                                                                            </div>


                                        </div>
                                                                            <div class="col-menu">
                                            <p class="d-md-none">lunch</p>
                                            <h3>Gà Nhồi Cà Tím + Lức Nâu</h3>
                                            Chicken Stuffed Eggplant &amp; Brown Rice
                                            <br>
                                            <div class="group-line">
                                                <span class="text-danger">568 Kcal | 49, 11, 56</span>
                                                                                                                                            </div>


                                        </div>
                                                                            <div class="col-menu">
                                            <p class="d-md-none">dinner</p>
                                            <h3>Mì quảng khô</h3>
                                            Dry Quang Noodle Hoi An
                                            <br>
                                            <div class="group-line">
                                                <span class="text-danger">520 Kcal | 45, 20, 29</span>
                                                                                                                                                    <div class="stickers">
                                                                                                                                                                                <div><img src="https://fitfood.vn/img/original/uploads/1-1729587033284.png"></div>
                                                                                                                                                                        </div>
                                                                                            </div>


                                        </div>
                                                                    </div>
                                                            </div>
                                                                                                            <div class="tab-pane fade" id="v-pills-fri-20250210" role="tabpanel" aria-labelledby="v-pills-fri-tab">
                                <div class="day-menu mb-3">
                                    <div class="col-menu d-none d-md-block">
                                        <div class="date">T6<br />14.02</div>
                                    </div>
                                                                            <div class="col-menu">
                                            <p class="d-md-none">breakfast</p>
                                            <h3>Miến dong gà xé</h3>
                                            Chicken Glass Noodle Soup
                                            <br>
                                            <div class="group-line">
                                                <span class="text-danger">460 Kcal | 40, 15, 38</span>
                                                                                                                                                    <div class="stickers">
                                                                                                                                                                                <div><img src="https://fitfood.vn/img/original/uploads/icon-web-menu-fitfood-17307105107826.png"></div>
                                                                                                                                                                        </div>
                                                                                            </div>


                                        </div>
                                                                            <div class="col-menu">
                                            <p class="d-md-none">lunch</p>
                                            <h3>Cá Nướng sả + Lức Tím</h3>
                                            Grilled Lemongrass Fish &amp; Brown Rice
                                            <br>
                                            <div class="group-line">
                                                <span class="text-danger">490 Kcal | 44, 20, 30</span>
                                                                                                                                            </div>


                                        </div>
                                                                            <div class="col-menu">
                                            <p class="d-md-none">dinner</p>
                                            <h3>Sườn mật ong + Lức nâu</h3>
                                            Yangzhou Rice with Honey Ribs
                                            <br>
                                            <div class="group-line">
                                                <span class="text-danger">545 Kcal | 25, 31, 40</span>
                                                                                                                                                    <div class="stickers">
                                                                                                                                                                                <div><img src="https://fitfood.vn/img/original/uploads/1-1729587033284.png"></div>
                                                                                                                                                                        </div>
                                                                                            </div>


                                        </div>
                                                                    </div>
                                                            </div>
                                                                </div>
                                    <div class="tab-item 20250217 active " data-img="https://fitfood.vn/img/original/menus/menu-1-17393329630633.jpg">
                                                                                                                                <div class="tab-pane fade disable active show" id="v-pills-mon-20250217" role="tabpanel" aria-labelledby="v-pills-mon-tab">
                                <div class="day-menu mb-3">
                                    <div class="col-menu d-none d-md-block">
                                        <div class="date">T2<br />17.02</div>
                                    </div>
                                                                            <div class="col-menu">
                                            <p class="d-md-none">breakfast</p>
                                            <h3>Salad Cá Ngừ Rau Củ</h3>
                                            Tuna Veggie Salad
                                            <br>
                                            <div class="group-line">
                                                <span class="text-danger">360 Kcal | 27, 15, 29</span>
                                                                                                                                            </div>


                                        </div>
                                                                            <div class="col-menu">
                                            <p class="d-md-none">lunch</p>
                                            <h3>Miến Hàn Quốc Xào Bò</h3>
                                            Stir-Fry Beef &amp; Glass Noodles
                                            <br>
                                            <div class="group-line">
                                                <span class="text-danger">550 Kcal | 67, 17, 32</span>
                                                                                                                                            </div>


                                        </div>
                                                                            <div class="col-menu">
                                            <p class="d-md-none">dinner</p>
                                            <h3>Gà mật ong + gạo lức</h3>
                                            Honey Chicken with Brown Rice
                                            <br>
                                            <div class="group-line">
                                                <span class="text-danger">503 Kcal | 33, 27, 32</span>
                                                                                                                                            </div>


                                        </div>
                                                                    </div>
                                                            </div>
                                                                                                            <div class="tab-pane fade" id="v-pills-tue-20250217" role="tabpanel" aria-labelledby="v-pills-tue-tab">
                                <div class="day-menu mb-3">
                                    <div class="col-menu d-none d-md-block">
                                        <div class="date">T3<br />18.02</div>
                                    </div>
                                                                            <div class="col-menu">
                                            <p class="d-md-none">breakfast</p>
                                            <h3>MÌ SƯỜN TIỀM</h3>
                                            Pork Rib Noodle Soup
                                            <br>
                                            <div class="group-line">
                                                <span class="text-danger">547 Kcal | 28, 35, 30</span>
                                                                                                                                                    <div class="stickers">
                                                                                                                                                                                <div><img src="https://fitfood.vn/img/original/uploads/7-1730711265852.png"></div>
                                                                                                                                                                                                                                            <div><img src="https://fitfood.vn/img/original/uploads/icon-web-menu-fitfood-17307105107826.png"></div>
                                                                                                                                                                        </div>
                                                                                            </div>


                                        </div>
                                                                            <div class="col-menu">
                                            <p class="d-md-none">lunch</p>
                                            <h3>Mực Kiểu Ấn + Gạo Lức</h3>
                                            Squid Curry with Brown Rice
                                            <br>
                                            <div class="group-line">
                                                <span class="text-danger">526 Kcal | 46, 14, 43</span>
                                                                                                                                                    <div class="stickers">
                                                                                                                                                                                <div><img src="https://fitfood.vn/img/original/uploads/7-1730711265852.png"></div>
                                                                                                                                                                        </div>
                                                                                            </div>


                                        </div>
                                                                            <div class="col-menu">
                                            <p class="d-md-none">dinner</p>
                                            <h3>Bò Xào Hành Cần</h3>
                                            Sauteed Beef with Vegetables
                                            <br>
                                            <div class="group-line">
                                                <span class="text-danger">466 Kcal | 29, 24, 33</span>
                                                                                                                                            </div>


                                        </div>
                                                                    </div>
                                                            </div>
                                                                                                            <div class="tab-pane fade" id="v-pills-wed-20250217" role="tabpanel" aria-labelledby="v-pills-wed-tab">
                                <div class="day-menu mb-3">
                                    <div class="col-menu d-none d-md-block">
                                        <div class="date">T4<br />19.02</div>
                                    </div>
                                                                            <div class="col-menu">
                                            <p class="d-md-none">breakfast</p>
                                            <h3>Salad Tôm Caesar</h3>
                                            Shrimp Caesar Salad
                                            <br>
                                            <div class="group-line">
                                                <span class="text-danger">385 Kcal | 21, 17, 35</span>
                                                                                                                                            </div>


                                        </div>
                                                                            <div class="col-menu">
                                            <p class="d-md-none">lunch</p>
                                            <h3>Gà sốt kem tiêu + Nui gạo lức</h3>
                                            Creamy Black Pepper Chicken with Pasta
                                            <br>
                                            <div class="group-line">
                                                <span class="text-danger">510 Kcal | 43, 24, 30</span>
                                                                                                                                            </div>


                                        </div>
                                                                            <div class="col-menu">
                                            <p class="d-md-none">dinner</p>
                                            <h3>Bò trứng muối + Gạo lức</h3>
                                            Beef Meatball &amp; Brown Rice
                                            <br>
                                            <div class="group-line">
                                                <span class="text-danger">457 Kcal | 30, 21, 33</span>
                                                                                                                                            </div>


                                        </div>
                                                                    </div>
                                                            </div>
                                                                                                            <div class="tab-pane fade" id="v-pills-thu-20250217" role="tabpanel" aria-labelledby="v-pills-thu-tab">
                                <div class="day-menu mb-3">
                                    <div class="col-menu d-none d-md-block">
                                        <div class="date">T5<br />20.02</div>
                                    </div>
                                                                            <div class="col-menu">
                                            <p class="d-md-none">breakfast</p>
                                            <h3>Bún nưa gà xé</h3>
                                            Chicken Shirataki Noodle Soup
                                            <br>
                                            <div class="group-line">
                                                <span class="text-danger">330 Kcal | 12, 10, 43</span>
                                                                                                                                                    <div class="stickers">
                                                                                                                                                                                <div><img src="https://fitfood.vn/img/original/uploads/icon-web-menu-fitfood-17307105107826.png"></div>
                                                                                                                                                                        </div>
                                                                                            </div>


                                        </div>
                                                                            <div class="col-menu">
                                            <p class="d-md-none">lunch</p>
                                            <h3>Cá Nướng Muối Ớt</h3>
                                            Spicy Grilled Fish &amp; Brown Rice
                                            <br>
                                            <div class="group-line">
                                                <span class="text-danger">493 Kcal | 41, 18, 38</span>
                                                                                                                                            </div>


                                        </div>
                                                                            <div class="col-menu">
                                            <p class="d-md-none">dinner</p>
                                            <h3>Mì Ý Dẹp Bò Bằm</h3>
                                            Beef Bolognese Linguine
                                            <br>
                                            <div class="group-line">
                                                <span class="text-danger">439 Kcal | 51, 11, 34</span>
                                                                                                                                            </div>


                                        </div>
                                                                    </div>
                                                            </div>
                                                                                                            <div class="tab-pane fade" id="v-pills-fri-20250217" role="tabpanel" aria-labelledby="v-pills-fri-tab">
                                <div class="day-menu mb-3">
                                    <div class="col-menu d-none d-md-block">
                                        <div class="date">T6<br />21.02</div>
                                    </div>
                                                                            <div class="col-menu">
                                            <p class="d-md-none">breakfast</p>
                                            <h3>Bún Thang Hà Nội</h3>
                                            Hanoi Chicken Noodle Soup
                                            <br>
                                            <div class="group-line">
                                                <span class="text-danger">510 Kcal | 41, 20, 41</span>
                                                                                                                                                    <div class="stickers">
                                                                                                                                                                                <div><img src="https://fitfood.vn/img/original/uploads/1-1729587033284.png"></div>
                                                                                                                                                                                                                                            <div><img src="https://fitfood.vn/img/original/uploads/icon-web-menu-fitfood-17307105107826.png"></div>
                                                                                                                                                                        </div>
                                                                                            </div>


                                        </div>
                                                                            <div class="col-menu">
                                            <p class="d-md-none">lunch</p>
                                            <h3>Cá Mắm xoài + Mì Rau Củ</h3>
                                            Green Mango Fish &amp; Egg Noodle
                                            <br>
                                            <div class="group-line">
                                                <span class="text-danger">565 Kcal | 67, 18, 33</span>
                                                                                                                                            </div>


                                        </div>
                                                                            <div class="col-menu">
                                            <p class="d-md-none">dinner</p>
                                            <h3>CƠM TRỘN HÀN QUỐC</h3>
                                            Healthy Korean Bibimbap
                                            <br>
                                            <div class="group-line">
                                                <span class="text-danger">555 Kcal | 36, 30, 33</span>
                                                                                                                                            </div>


                                        </div>
                                                                    </div>
                                                            </div>
                                                                </div>
                                    <div class="tab-item 20250224  " >
                                                                                                                                <div class="tab-pane fade active show" id="v-pills-mon-20250224" role="tabpanel" aria-labelledby="v-pills-mon-tab">
                                <div class="day-menu mb-3">
                                    <div class="col-menu d-none d-md-block">
                                        <div class="date">T2<br />24.02</div>
                                    </div>
                                                                            <div class="col-menu">
                                            <p class="d-md-none">breakfast</p>
                                            <h3>Bò Khoai Tây Đút Lò</h3>
                                            Loaded Baked Potatoes
                                            <br>
                                            <div class="group-line">
                                                <span class="text-danger">437 Kcal | 42, 17, 26</span>
                                                                                                                                            </div>


                                        </div>
                                                                            <div class="col-menu">
                                            <p class="d-md-none">lunch</p>
                                            <h3>Heo Sốt Á + Mì Rau Củ</h3>
                                            Grilled Pork W Bell Pepper + Noodles
                                            <br>
                                            <div class="group-line">
                                                <span class="text-danger">600 Kcal | 43, 24, 40</span>
                                                                                                                                            </div>


                                        </div>
                                                                            <div class="col-menu">
                                            <p class="d-md-none">dinner</p>
                                            <h3>Gà Nướng Xá Xíu + Gạo Lức</h3>
                                            Charsiu Chicken + Brơwn Rice
                                            <br>
                                            <div class="group-line">
                                                <span class="text-danger">506 Kcal | 48, 8, 50</span>
                                                                                                                                            </div>


                                        </div>
                                                                    </div>
                                                            </div>
                                                                                                            <div class="tab-pane fade" id="v-pills-tue-20250224" role="tabpanel" aria-labelledby="v-pills-tue-tab">
                                <div class="day-menu mb-3">
                                    <div class="col-menu d-none d-md-block">
                                        <div class="date">T3<br />25.02</div>
                                    </div>
                                                                            <div class="col-menu">
                                            <p class="d-md-none">breakfast</p>
                                            <h3>Bánh Canh Chả Cá</h3>
                                            Fish Cake Noodle Soup
                                            <br>
                                            <div class="group-line">
                                                <span class="text-danger">415 Kcal | 48, 15, 22</span>
                                                                                                                                                    <div class="stickers">
                                                                                                                                                                                <div><img src="https://fitfood.vn/img/original/uploads/1-1729587033284.png"></div>
                                                                                                                                                                                                                                            <div><img src="https://fitfood.vn/img/original/uploads/icon-web-menu-fitfood-17307105107826.png"></div>
                                                                                                                                                                        </div>
                                                                                            </div>


                                        </div>
                                                                            <div class="col-menu">
                                            <p class="d-md-none">lunch</p>
                                            <h3>Nui Thịt Heo Đài Loan</h3>
                                            Taiwanese Pork Pasta
                                            <br>
                                            <div class="group-line">
                                                <span class="text-danger">502 Kcal | 44, 19, 29</span>
                                                                                                                                            </div>


                                        </div>
                                                                            <div class="col-menu">
                                            <p class="d-md-none">dinner</p>
                                            <h3>Bò xào nấm + gạo lức</h3>
                                            Beef Mushroom &amp; Brown Rice
                                            <br>
                                            <div class="group-line">
                                                <span class="text-danger">410 Kcal | 35, 19, 23</span>
                                                                                                                                            </div>


                                        </div>
                                                                    </div>
                                                            </div>
                                                                                                            <div class="tab-pane fade" id="v-pills-wed-20250224" role="tabpanel" aria-labelledby="v-pills-wed-tab">
                                <div class="day-menu mb-3">
                                    <div class="col-menu d-none d-md-block">
                                        <div class="date">T4<br />26.02</div>
                                    </div>
                                                                            <div class="col-menu">
                                            <p class="d-md-none">breakfast</p>
                                            <h3>Bánh Canh Chả Cá</h3>
                                            Fish Cake Noodle Soup
                                            <br>
                                            <div class="group-line">
                                                <span class="text-danger">415 Kcal | 48, 15, 22</span>
                                                                                                                                                    <div class="stickers">
                                                                                                                                                                                <div><img src="https://fitfood.vn/img/original/uploads/1-1729587033284.png"></div>
                                                                                                                                                                                                                                            <div><img src="https://fitfood.vn/img/original/uploads/icon-web-menu-fitfood-17307105107826.png"></div>
                                                                                                                                                                        </div>
                                                                                            </div>


                                        </div>
                                                                            <div class="col-menu">
                                            <p class="d-md-none">lunch</p>
                                            <h3>Nui Thịt Heo Đài Loan</h3>
                                            Taiwanese Pork Pasta
                                            <br>
                                            <div class="group-line">
                                                <span class="text-danger">502 Kcal | 44, 19, 29</span>
                                                                                                                                            </div>


                                        </div>
                                                                            <div class="col-menu">
                                            <p class="d-md-none">dinner</p>
                                            <h3>Bò Hầm Pate</h3>
                                            Beef Stew Pate Caldereta
                                            <br>
                                            <div class="group-line">
                                                <span class="text-danger">600 Kcal | 42, 24, 42</span>
                                                                                                                                            </div>


                                        </div>
                                                                    </div>
                                                            </div>
                                                                                                            <div class="tab-pane fade" id="v-pills-thu-20250224" role="tabpanel" aria-labelledby="v-pills-thu-tab">
                                <div class="day-menu mb-3">
                                    <div class="col-menu d-none d-md-block">
                                        <div class="date">T5<br />27.02</div>
                                    </div>
                                                                            <div class="col-menu">
                                            <p class="d-md-none">breakfast</p>
                                            <h3>Salad Heo kiểu Nhật</h3>
                                            Japanese Minced Pork Salad
                                            <br>
                                            <div class="group-line">
                                                <span class="text-danger">421 Kcal | 21, 25, 30</span>
                                                                                                                                            </div>


                                        </div>
                                                                            <div class="col-menu">
                                            <p class="d-md-none">lunch</p>
                                            <h3>GÀ NƯỚNG CARI</h3>
                                            Fried Chicken w Curry Sauce
                                            <br>
                                            <div class="group-line">
                                                <span class="text-danger">550 Kcal | 33, 30, 35</span>
                                                                                                                                            </div>


                                        </div>
                                                                            <div class="col-menu">
                                            <p class="d-md-none">dinner</p>
                                            <h3>Tôm Cháy Tỏi + Cous Cous</h3>
                                            Garlic Shirmp W Cous Cous
                                            <br>
                                            <div class="group-line">
                                                <span class="text-danger">509 Kcal | 53, 16, 33</span>
                                                                                                                                            </div>


                                        </div>
                                                                    </div>
                                                            </div>
                                                                                                            <div class="tab-pane fade" id="v-pills-fri-20250224" role="tabpanel" aria-labelledby="v-pills-fri-tab">
                                <div class="day-menu mb-3">
                                    <div class="col-menu d-none d-md-block">
                                        <div class="date">T6<br />28.02</div>
                                    </div>
                                                                            <div class="col-menu">
                                            <p class="d-md-none">breakfast</p>
                                            <h3>Bún bò huế</h3>
                                            Huế beef noodle Soup
                                            <br>
                                            <div class="group-line">
                                                <span class="text-danger">435 Kcal | 45, 9, 40</span>
                                                                                                                                                    <div class="stickers">
                                                                                                                                                                                <div><img src="https://fitfood.vn/img/original/uploads/icon-web-menu-fitfood-17307105107826.png"></div>
                                                                                                                                                                        </div>
                                                                                            </div>


                                        </div>
                                                                            <div class="col-menu">
                                            <p class="d-md-none">lunch</p>
                                            <h3>Chả tôm rong biển</h3>
                                            Seaweed shrimp pancake
                                            <br>
                                            <div class="group-line">
                                                <span class="text-danger">450 Kcal | 45, 18, 27</span>
                                                                                                                                                    <div class="stickers">
                                                                                                                                                                                <div><img src="https://fitfood.vn/img/original/uploads/7-1730711265852.png"></div>
                                                                                                                                                                        </div>
                                                                                            </div>


                                        </div>
                                                                            <div class="col-menu">
                                            <p class="d-md-none">dinner</p>
                                            <h3>Gà xí muội + Mì rau củ</h3>
                                            Apricot Chicken &amp; Egg Noodles
                                            <br>
                                            <div class="group-line">
                                                <span class="text-danger">520 Kcal | 30, 27, 28</span>
           </div>
                                        </div>
                                                                    </div>
                                                            </div>
                                                                </div>
                                </div>
            </div>
            </div>  
        </div>
    </div>
</section>     
    </main>

    <?php
        include ("footer.php")
    ?>
        <!-- JAVASCRIPT FILES -->
        <script src="js/jquery.min.js"></script>
        <script src="js/bootstrap.bundle.min.js"></script>
        <script src="js/custom.js"></script>
        <script src="js/menu.js"></script>
    </body>
</html>
