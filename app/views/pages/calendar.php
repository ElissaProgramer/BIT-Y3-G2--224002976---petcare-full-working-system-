<?php
/**
 * PetCare — Public Availability Calendar
 */


$pageTitle = 'Availability — ' . SITE_NAME;

// Tell the footer to load calendar.js for this page only
$pageScripts = ['calendar.js'];

require INCLUDES_PATH . '/header.php';
?>

<section class="section">
    <div class="container">
        <header class="section__head">
            <h1>Availability calendar</h1>
            <p>Read-only view. Sign in to book a slot.</p>
        </header>

        <div class="calendar-layout">

            <div class="calendar">
                <div class="calendar__month">
                    <h2>June 2026</h2>
                    <p class="calendar__note">Monday – Saturday appointments</p>
                </div>

                <div class="calendar__grid" id="publicCalendar" role="grid" aria-label="June 2026 availability">
                    <div class="calendar__head" role="columnheader">Mon</div>
                    <div class="calendar__head" role="columnheader">Tue</div>
                    <div class="calendar__head" role="columnheader">Wed</div>
                    <div class="calendar__head" role="columnheader">Thu</div>
                    <div class="calendar__head" role="columnheader">Fri</div>
                    <div class="calendar__head" role="columnheader">Sat</div>
                    <div class="calendar__head" role="columnheader">Sun</div>

                    <div class="calendar__cell" data-day="1"  tabindex="0" role="gridcell"><span class="calendar__day">1</span><span class="calendar__status calendar__status--open">Open</span></div>
                    <div class="calendar__cell" data-day="2"  tabindex="0" role="gridcell"><span class="calendar__day">2</span><span class="calendar__status calendar__status--few">Few left</span></div>
                    <div class="calendar__cell" data-day="3"  tabindex="0" role="gridcell"><span class="calendar__day">3</span><span class="calendar__status calendar__status--open">Open</span></div>
                    <div class="calendar__cell" data-day="4"  tabindex="0" role="gridcell"><span class="calendar__day">4</span><span class="calendar__status calendar__status--open">Open</span></div>
                    <div class="calendar__cell" data-day="5"  tabindex="0" role="gridcell"><span class="calendar__day">5</span><span class="calendar__status calendar__status--full">Full</span></div>
                    <div class="calendar__cell" data-day="6"  tabindex="0" role="gridcell"><span class="calendar__day">6</span><span class="calendar__status calendar__status--open">Open</span></div>
                    <div class="calendar__cell calendar__cell--closed" role="gridcell"><span class="calendar__day">7</span><span class="calendar__status calendar__status--closed">Closed</span></div>

                    <div class="calendar__cell" data-day="8"  tabindex="0" role="gridcell"><span class="calendar__day">8</span><span class="calendar__status calendar__status--open">Open</span></div>
                    <div class="calendar__cell" data-day="9"  tabindex="0" role="gridcell"><span class="calendar__day">9</span><span class="calendar__status calendar__status--open">Open</span></div>
                    <div class="calendar__cell" data-day="10" tabindex="0" role="gridcell"><span class="calendar__day">10</span><span class="calendar__status calendar__status--few">Few left</span></div>
                    <div class="calendar__cell" data-day="11" tabindex="0" role="gridcell"><span class="calendar__day">11</span><span class="calendar__status calendar__status--open">Open</span></div>
                    <div class="calendar__cell" data-day="12" tabindex="0" role="gridcell"><span class="calendar__day">12</span><span class="calendar__status calendar__status--open">Open</span></div>
                    <div class="calendar__cell" data-day="13" tabindex="0" role="gridcell"><span class="calendar__day">13</span><span class="calendar__status calendar__status--full">Full</span></div>
                    <div class="calendar__cell calendar__cell--closed" role="gridcell"><span class="calendar__day">14</span><span class="calendar__status calendar__status--closed">Closed</span></div>

                    <div class="calendar__cell" data-day="15" tabindex="0" role="gridcell"><span class="calendar__day">15</span><span class="calendar__status calendar__status--few">Few left</span></div>
                    <div class="calendar__cell" data-day="16" tabindex="0" role="gridcell"><span class="calendar__day">16</span><span class="calendar__status calendar__status--open">Open</span></div>
                    <div class="calendar__cell" data-day="17" tabindex="0" role="gridcell"><span class="calendar__day">17</span><span class="calendar__status calendar__status--open">Open</span></div>
                    <div class="calendar__cell" data-day="18" tabindex="0" role="gridcell"><span class="calendar__day">18</span><span class="calendar__status calendar__status--open">Open</span></div>
                    <div class="calendar__cell" data-day="19" tabindex="0" role="gridcell"><span class="calendar__day">19</span><span class="calendar__status calendar__status--full">Full</span></div>
                    <div class="calendar__cell" data-day="20" tabindex="0" role="gridcell"><span class="calendar__day">20</span><span class="calendar__status calendar__status--open">Open</span></div>
                    <div class="calendar__cell calendar__cell--closed" role="gridcell"><span class="calendar__day">21</span><span class="calendar__status calendar__status--closed">Closed</span></div>

                    <div class="calendar__cell" data-day="22" tabindex="0" role="gridcell"><span class="calendar__day">22</span><span class="calendar__status calendar__status--open">Open</span></div>
                    <div class="calendar__cell" data-day="23" tabindex="0" role="gridcell"><span class="calendar__day">23</span><span class="calendar__status calendar__status--open">Open</span></div>
                    <div class="calendar__cell" data-day="24" tabindex="0" role="gridcell"><span class="calendar__day">24</span><span class="calendar__status calendar__status--few">Few left</span></div>
                    <div class="calendar__cell" data-day="25" tabindex="0" role="gridcell"><span class="calendar__day">25</span><span class="calendar__status calendar__status--open">Open</span></div>
                    <div class="calendar__cell" data-day="26" tabindex="0" role="gridcell"><span class="calendar__day">26</span><span class="calendar__status calendar__status--open">Open</span></div>
                    <div class="calendar__cell" data-day="27" tabindex="0" role="gridcell"><span class="calendar__day">27</span><span class="calendar__status calendar__status--open">Open</span></div>
                    <div class="calendar__cell calendar__cell--closed" role="gridcell"><span class="calendar__day">28</span><span class="calendar__status calendar__status--closed">Closed</span></div>

                    <div class="calendar__cell" data-day="29" tabindex="0" role="gridcell"><span class="calendar__day">29</span><span class="calendar__status calendar__status--open">Open</span></div>
                    <div class="calendar__cell" data-day="30" tabindex="0" role="gridcell"><span class="calendar__day">30</span><span class="calendar__status calendar__status--open">Open</span></div>
                    <div class="calendar__cell calendar__cell--empty" role="gridcell"></div>
                    <div class="calendar__cell calendar__cell--empty" role="gridcell"></div>
                    <div class="calendar__cell calendar__cell--empty" role="gridcell"></div>
                    <div class="calendar__cell calendar__cell--empty" role="gridcell"></div>
                    <div class="calendar__cell calendar__cell--empty" role="gridcell"></div>
                </div>

                <div class="calendar__legend" aria-label="Legend">
                    <span><span class="calendar__status calendar__status--open">Open</span> available</span>
                    <span><span class="calendar__status calendar__status--few">Few left</span> filling up</span>
                    <span><span class="calendar__status calendar__status--full">Full</span> fully booked</span>
                    <span><span class="calendar__status calendar__status--closed">Closed</span> closed</span>
                </div>
            </div>

            <aside class="calendar-side" id="calendarSide" aria-live="polite">
                <h3 class="calendar-side__title">Select a day</h3>
                <ul class="slots">
                    <li class="slots__empty">Click a day to see time slots.</li>
                </ul>
                <a href="<?= BASE_URL ?>/login.php" class="btn btn--primary btn--block">Sign in to book</a>
            </aside>

        </div>
    </div>
</section>

<?php require INCLUDES_PATH . '/footer.php'; ?>