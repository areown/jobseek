<?php

use Framework\Session; ?>

<div class="layout">
    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">

        <!-- Brand / Toggle -->
        <button class="sidebar-brand" onclick="toggleSidebar()">
            <i class="fa-solid fa-briefcase"></i>
            <span class="logo-text">JobSeek</span>
        </button>

        <!-- Navigation -->
        <nav class="sidebar-nav">
            <?php if (Session::has('user')): ?>

                <a href="/" class="sidebar-link active">
                    <i class="fa-solid fa-home"></i>
                    <span>Home</span>
                </a>

                <a href="/listings/create" class="sidebar-link highlight">
                    <i class="fa-solid fa-circle-plus"></i>
                    <span>Post a Job</span>
                </a>

                <a href="/listings" class="sidebar-link">
                    <i class="fa-solid fa-list"></i>
                    <span>Jobs</span>
                </a>
                <!-- Bottom Section -->
                <div class="sidebar-bottom">

                    <div class="sidebar-account">


                        <!-- Logout -->
                        <form method="POST" action="/auth/logout">
                            <button type="submit" class="sidebar-link danger logout-btn">
                                <span><?= Session::get('user')['name'] ?? 'User'; ?></span>
                                <i class="fa-solid fa-right-from-bracket"></i>
                            </button>
                        </form>
                    </div>

                </div>
            <?php else: ?>
                <a href="/auth/login" class="sidebar-link active">
                    <i class="fa-solid fa-sign-in-alt"></i>
                    <span>Login</span>
                </a>
                <a href="/auth/register" class="sidebar-link">
                    <i class="fa-solid fa-user-plus"></i>
                    <span>Register</span>
                </a>
            <?php endif; ?>
        </nav>
    </aside>
</div>