@extends('layouts.admin')

@section('content')
    <!-- Header Area -->
    <div class="header-subtitle">
        <div>
            <h1 class="header-title">Dashboard Overview</h1>
            <p>Monitoring performance across all channels</p>
        </div>
        <div class="last-updated">
            Last updated: Today, 10:45 AM
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid">
        <!-- Card 1 -->
        <div class="stat-card">
            <div class="stat-label">Total Article Views</div>
            <div class="stat-value-row">
                <span class="stat-value">12.450</span>
                <span class="stat-badge positive">+12.5%</span>
            </div>
        </div>
        <!-- Card 2 -->
        <div class="stat-card">
            <div class="stat-label">Published Articles</div>
            <div class="stat-value-row">
                <span class="stat-value">1</span>
                <span class="stat-badge positive">+3</span>
            </div>
        </div>
        <!-- Card 3 -->
        <div class="stat-card">
            <div class="stat-label">Avg. Read Time</div>
            <div class="stat-value-row">
                <span class="stat-value">4:22m</span>
                <span class="stat-badge negative">-0.4%</span>
            </div>
        </div>
        <!-- Card 4 -->
        <div class="stat-card">
            <div class="stat-label">Active Editors</div>
            <div class="stat-value-row">
                <span class="stat-value">12</span>
                <span class="stat-badge neutral">0</span>
            </div>
        </div>
    </div>

    <!-- Charts & Lists Section -->
    <div class="dashboard-grid">
        <!-- Traffic Trends -->
        <div class="chart-section">
            <h3 class="section-title">Traffic Trends (Last 7 Days)</h3>
            <!-- Placeholder for Chart -->
            <div class="chart-placeholder" role="img" aria-label="Traffic trend chart for the last seven days">
                <div class="chart-axis" aria-hidden="true">
                    <span>4000</span>
                    <span>3000</span>
                    <span>2000</span>
                    <span>1000</span>
                </div>
                <svg class="traffic-chart" viewBox="0 0 860 260" preserveAspectRatio="none" aria-hidden="true">
                    <defs>
                        <linearGradient id="traffic-fill" x1="0" x2="0" y1="0" y2="1">
                            <stop offset="0%" stop-color="#6366f1" stop-opacity=".12" />
                            <stop offset="100%" stop-color="#6366f1" stop-opacity="0" />
                        </linearGradient>
                    </defs>
                    <path class="chart-area" d="M0 16 C65 52 115 83 145 100 S240 184 285 174 S375 105 430 112 S530 198 575 184 S690 157 715 138 S810 76 860 55 V260 H0 Z" />
                    <path class="chart-line" d="M0 16 C65 52 115 83 145 100 S240 184 285 174 S375 105 430 112 S530 198 575 184 S690 157 715 138 S810 76 860 55" />
                </svg>
                <div class="chart-days" aria-hidden="true">
                    <span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span><span>Sun</span>
                </div>
            </div>
        </div>

        <!-- Top Performing Stories -->
        <div class="top-stories">
            <h3 class="section-title">Top Performing Stories</h3>

            <div class="story-item">
                <div class="story-info">
                    <h4>New Policy Reform Impacts Small Busin...</h4>
                    <span class="story-meta">Economy • Sarah Jenkins</span>
                </div>
                <div class="story-views">12.4k</div>
            </div>

            <div class="story-item">
                <div class="story-info">
                    <h4 style="color: #64748b;">Politics • Alex Editor</h4>
                </div>
                <div class="story-views" style="color: #6366f1;">0</div>
            </div>

            <div style="text-align: center; margin-top: 20px;">
                <a href="#" style="color: #6366f1; text-decoration: none; font-size: 14px; font-weight: 500;">View full report</a>
            </div>
        </div>
    </div>

    
@endsection
