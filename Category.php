                            <!-- Start Single Sidebar Widget -->
                        <div class="sidebar-single-widget">
                            <h6 class="sidebar-title">CATEGORIES</h6>
                            <div class="sidebar-content">
                                <ul class="sidebar-menu">
                                    <li>
                                        <ul class="sidebar-menu-collapse">
                                            <!-- Start Single Menu Collapse List -->
                                            <li class="sidebar-menu-collapse-list">
                                                <div class="accordion">
                                                </div>
                                            </li> <!-- End Single Menu Collapse List -->
                                        </ul>
                                    </li>
                                    <?php
                                         while ($row = mysqli_fetch_array($kq)){
                                    ?>
                                    <li>
                                        <a href="shop-grid-sidebar-left.php?idds=<?php echo $row['id']; ?>" ><?php echo $row['tendanhmuc'] ?> <i class="fa-brands fa-salesforce"></i></a></li>
                                    <?php }?>
                                </ul>
                            </div>
                        </div> <!-- End Single Sidebar Widget -->
