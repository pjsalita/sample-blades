<x-jet-form-section submit="submit">
    <x-slot name="title">
        @if(!!$schedule)
            Update Schedule
        @else
            Schedule Details
        @endif
    </x-slot>

    <x-slot name="description">
        @if(!!$schedule)
            Update the schedule details by filling out the form.
        @else
            Fill out the form to create a new schedule for a power interruption.
        @endif
    </x-slot>

    <x-slot name="form">
        <div class="col-span-6 sm:col-span-6">
            <x-jet-label for="title" value="Title" />
            <x-jet-input id="title" maxlength="255" type="text" class="block w-full mt-1" wire:model.defer="title" />
            <x-jet-input-error for="title" class="mt-2" />
        </div>

        <div class="col-span-6 sm:col-span-6">
            <x-jet-label for="description" value="Description" />
            <x-jet-input id="description" maxlength="255" type="textarea" class="block w-full mt-1" wire:model.defer="description" />
            <x-jet-input-error for="description" class="mt-2" />
        </div>

        <div class="col-span-6 sm:col-span-6" wire:ignore>
            <x-jet-label for="content" value="Content" />
            <div id="content" class="hidden">{!! $content !!}</div>
        </div>

        <!-- Date Range Picker -->
        <div class="col-span-6 sm:col-span-6" x-data="app()" x-init="initDate();" x-cloak>
            <div class="relative" @keydown.escape="closeDatepicker()" @click.away="closeDatepicker()">
                <div class="flex items-center mt-3 bg-gray-200 border rounded-md">
                    <div class="relative w-full">
                        <input
                            type="text"
                            @click="endToShow = 'from'; initDate(); showDatepicker = true"
                            x-model="dateTimeFromValue"
                            placeholder="Start Date"
                            readonly
                            class="block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                        />
                        <div class="absolute top-0 right-0 px-3 py-2">
                            <svg class="w-6 h-6 text-gray-400"  fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="inline-block h-full px-2">to</div>
                    <div class="relative w-full">
                        <input
                            type="text"
                            @click="endToShow = 'to'; initDate(); showDatepicker = true"
                            x-model="dateTimeToValue"
                            placeholder="End Date"
                            readonly
                            class="block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                        />
                        <div class="absolute top-0 right-0 px-3 py-2">
                            <svg class="w-6 h-6 text-gray-400"  fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                    </div>
                </div>
                <div>
                    <x-jet-input-error for="start_date" class="mt-2" />
                    <x-jet-input-error for="end_date" class="mt-2" />
                </div>


                <!-- Calendar -->
                <div
                    class="absolute z-10 p-4 mb-2 bg-white border-2 border-gray-200 rounded-lg shadow"
                    :class="{'left-0': endToShow === 'from', 'right-0': endToShow === 'to' }"
                    style="width: 17rem; bottom: 100%"
                    x-show.transition="showDatepicker"
                >
                    <div class="flex items-center justify-between mb-2">
                        <div>
                            <span x-text="MONTH_NAMES[month]" class="text-lg font-bold text-gray-800"></span>
                            <span x-text="year" class="ml-1 text-lg font-normal text-gray-600"></span>
                        </div>
                        <div>
                            <button
                                type="button"
                                class="inline-flex p-1 transition duration-100 ease-in-out rounded-full cursor-pointer hover:bg-gray-200"
                                @click="if (month == 0) {year--; month=11;} else {month--;} getNoOfDays()">
                                <svg class="inline-flex w-6 h-6 text-gray-500"  fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                </svg>
                            </button>
                            <button
                                type="button"
                                class="inline-flex p-1 transition duration-100 ease-in-out rounded-full cursor-pointer hover:bg-gray-200"
                                @click="if (month == 11) {year++; month=0;} else {month++;}; getNoOfDays()">
                                <svg class="inline-flex w-6 h-6 text-gray-500"  fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="flex flex-wrap mb-3 -mx-1">
                        <template x-for="(day, index) in DAYS" :key="index">
                            <div style="width: 14.26%" class="px-1">
                                <div
                                    x-text="day"
                                    class="text-xs font-medium text-center text-gray-800"
                                ></div>
                            </div>
                        </template>
                    </div>

                    <div class="flex flex-wrap -mx-1">
                        <template x-for="blankday in blankdays">
                            <div
                                style="width: 14.28%"
                                class="p-1 text-sm text-center border border-transparent"
                            ></div>
                        </template>
                        <template x-for="(date, dateIndex) in no_of_days" :key="dateIndex">
                            <div style="width: 14.28%">
                                <div
                                    @click="getDateValue(date)"
                                    x-text="date"
                                    class="p-1 text-sm leading-loose text-center transition duration-100 ease-in-out cursor-pointer hover:bg-blue-200"
                                    :class="{'font-bold': isToday(date) == true, 'bg-blue-800 text-white rounded-l-full': isDateFrom(date) == true, 'bg-blue-800 text-white rounded-r-full': isDateTo(date) == true, 'bg-blue-200': isInRange(date) == true, 'cursor-not-allowed opacity-25': isDisabled(date) }"
                                    :disabled="isDisabled(date)"
                                ></div>
                            </div>
                        </template>
                    </div>

                    <div class="w-full p-5 mt-2 bg-white rounded-lg shadow-xl">
                        <template x-if="endToShow === 'from'">
                            <div class="flex items-center justify-center">
                                <select x-model="fromHours" @change="getTimeValue()" class="block p-2 mt-1 text-center border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 bg-none">
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                    <option value="4">4</option>
                                    <option value="5">5</option>
                                    <option value="6">6</option>
                                    <option value="7">7</option>
                                    <option value="8">8</option>
                                    <option value="9">9</option>
                                    <option value="10">10</option>
                                    <option value="11">11</option>
                                    <option value="0">12</option>
                                </select>
                                <span class="mx-3 text-xl">:</span>
                                <select x-model="fromMinutes" @change="getTimeValue()" class="block p-2 mt-1 mr-4 text-center border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 bg-none">
                                    <option value="0">00</option>
                                    <option value="30">30</option>
                                </select>
                                <select x-model="fromAmpm" @change="getTimeValue()" class="block p-2 mt-1 text-center border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 bg-none">
                                    <option value="am">AM</option>
                                    <option value="pm">PM</option>
                                </select>
                            </div>
                        </template>

                        <template x-if="endToShow === 'to'">
                            <div class="flex items-center justify-center">
                                <select x-model="toHours" @change="getTimeValue()" class="block p-2 mt-1 text-center border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 bg-none">
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                    <option value="4">4</option>
                                    <option value="5">5</option>
                                    <option value="6">6</option>
                                    <option value="7">7</option>
                                    <option value="8">8</option>
                                    <option value="9">9</option>
                                    <option value="10">10</option>
                                    <option value="11">11</option>
                                    <option value="0">12</option>
                                </select>
                                <span class="mx-3 text-xl">:</span>
                                <select x-model="toMinutes" @change="getTimeValue()" class="block p-2 mt-1 mr-4 text-center border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 bg-none">
                                    <option value="0">00</option>
                                    <option value="30">30</option>
                                </select>
                                <select x-model="toAmpm" @change="getTimeValue()" class="block p-2 mt-1 text-center border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 bg-none">
                                    <option value="am">AM</option>
                                    <option value="pm">PM</option>
                                </select>
                            </div>
                        </template>
                    </div>
                </div>

            </div>
        </div>
    </x-slot>

    <x-slot name="actions">
        <x-jet-button href="{{ route('schedules.index') }}" class="mx-2">
            Cancel
        </x-jet-button>
        <x-jet-button>
            {{ !!$schedule ? "Update" : "Create"}}
        </x-jet-button>
    </x-slot>
</x-jet-form-section>

@push('scripts')
<script>
    window.addEventListener("load", function() {
        ClassicEditor
            .create( document.querySelector( '#content' ), {
                autosave: {
                    waitingTime: 1000,
                    save( editor ) {
                        const data = editor.getData()
                        @this.content = data;
                    }
                }
            } )
            .then( newEditor => {})
            .catch( error => console.error( error ));
    });

    const MONTH_NAMES = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
    const DAYS = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];

    function app() {
        return {
            showDatepicker: false,
            dateFromValue: '',
            dateToValue: '',
            dateTimeFromValue: @entangle('start_date').defer,
            dateTimeToValue: @entangle('end_date').defer,
            currentDate: null,
            dateFrom: null,
            dateTo: null,
            endToShow: '',
            month: '',
            year: '',
            no_of_days: [],
            blankdays: [],
            fromHours: 0,
            fromMinutes: 0,
            fromAmpm: 'am',
            toHours: 0,
            toMinutes: 0,
            toAmpm: 'am',

            convertFromYmd(dateYmd) {
                return new Date(dateYmd);
            },

            convertToYmd(dateObject) {
                const year = dateObject.getFullYear();
                const month = dateObject.getMonth() + 1;
                const date = dateObject.getDate();

                return year + "-" + ('0' + month).slice(-2) + "-" +  ('0' + date).slice(-2);
            },

            initDate() {
                if ( ! this.dateFrom ) {
                    if ( this.dateTimeFromValue ) {
                        this.dateFrom = this.convertFromYmd( this.dateTimeFromValue );

                        const hours = this.dateFrom.getHours();
                        this.fromHours = hours > 11 ? hours - 12 : hours;
                        this.fromMinutes = this.dateFrom.getMinutes();
                        this.fromAmpm = hours > 11 ? 'pm' : 'am';
                    }
                }
                if ( ! this.dateTo ) {
                    if ( this.dateTimeToValue ) {
                        this.dateTo = this.convertFromYmd( this.dateTimeToValue );

                        const hours = this.dateTo.getHours();
                        this.toHours = hours > 12 ? hours - 12 : hours;
                        this.toMinutes = this.dateTo.getMinutes();
                        this.toAmpm = hours > 12 ? 'pm' : 'am';
                    }
                }
                if ( ! this.dateFrom ) {
                    this.dateFrom = this.dateTo;
                }
                if ( this.endToShow === 'from' && this.dateFrom ) {
                    this.currentDate = this.dateFrom;
                } else if ( this.endToShow === 'to' && this.dateTo ) {
                    this.currentDate = this.dateTo;
                } else {
                    this.currentDate = new Date();
                }
                currentMonth = this.currentDate.getMonth();
                currentYear = this.currentDate.getFullYear();
                if ( this.month !== currentMonth || this.year !== currentYear ) {
                    this.month = currentMonth;
                    this.year = currentYear;
                    this.getNoOfDays();
                }
                this.setDateValues();
            },

            isToday(date) {
                const today = new Date();
                const d = new Date(this.year, this.month, date);

                return today.toDateString() === d.toDateString();
            },

            isDateFrom(date) {
                const d = new Date(this.year, this.month, date);

                return d.toDateString() === this.dateFromValue;
            },

            isDateTo(date) {
                const d = new Date(this.year, this.month, date);

                return d.toDateString() === this.dateToValue;
            },

            isInRange(date) {
                const d = new Date(this.year, this.month, date);
                const dateTo = this.dateTo ? new Date(this.dateTo.getFullYear(), this.dateTo.getMonth(), this.dateTo.getDate()) : null;

                return d > this.dateFrom && d < dateTo;
            },

            isDisabled(date) {
                const d = new Date(this.year, this.month, date);
                const datetime = new Date();
                const today = new Date(datetime.getFullYear(), datetime.getMonth(), datetime.getDate());
                const dateFrom = this.dateFrom ? new Date(this.dateFrom.getFullYear(), this.dateFrom.getMonth(), this.dateFrom.getDate()) : null;
                const dateTo = this.dateTo ? new Date(this.dateTo.getFullYear(), this.dateTo.getMonth(), this.dateTo.getDate()) : null;

                if ( this.endToShow === 'from' && this.dateTo && d > dateTo ) {
                    return true;
                }
                if ( this.endToShow === 'to' && this.dateFrom && d < dateFrom ) {
                    return true;
                }
                if ( d < today ) {
                    return true;
                }

                return false;
            },

            setDateValues() {
                if (this.dateFrom) {
                    this.dateFromValue = this.dateFrom.toDateString();
                    this.dateTimeFromValue = this.dateFrom.toLocaleString();
                }
                if (this.dateTo) {
                    this.dateToValue = this.dateTo.toDateString();
                    this.dateTimeToValue = this.dateTo.toLocaleString();
                }
            },

            getDateValue(date) {
                if (!this.isDisabled(date)) {
                    const ampm = this.endToShow === 'from' ? this.fromAmpm : this.toAmpm;
                    const addedHours = ampm === 'pm' ? 12 : 0;
                    const hours = this.endToShow === 'from' ? +this.fromHours + addedHours : +this.toHours + addedHours;
                    const minutes = this.endToShow === 'from' ? this.fromMinutes : this.toMinutes;
                    let selectedDate = new Date(this.year, this.month, date, hours, minutes);

                    if ( this.endToShow === 'from' && ( ! this.dateTo || selectedDate <= this.dateTo ) ) {
                        this.dateFrom = selectedDate;
                    } else if ( this.endToShow === 'to' && ( ! this.dateFrom || selectedDate >= this.dateFrom ) ) {
                        this.dateTo = selectedDate;
                        if ( ! this.dateFrom ) {
                            this.dateFrom = new Date(this.year, this.month, date);
                        }
                    }
                    this.setDateValues();
                    // this.closeDatepicker();
                }
            },

            getTimeValue() {
                if (this.endToShow === 'from' && this.dateFrom) {
                    this.getDateValue(this.dateFrom.getDate());
                }
                if (this.endToShow === 'to' && this.dateTo) {
                    this.getDateValue(this.dateTo.getDate());
                }
            },

            getNoOfDays() {
                let daysInMonth = new Date(this.year, this.month + 1, 0).getDate();

                // find where to start calendar day of week
                let dayOfWeek = new Date(this.year, this.month).getDay();
                let blankdaysArray = [];
                for ( var i=1; i <= dayOfWeek; i++) {
                    blankdaysArray.push(i);
                }

                let daysArray = [];
                for ( var i=1; i <= daysInMonth; i++) {
                    daysArray.push(i);
                }

                this.blankdays = blankdaysArray;
                this.no_of_days = daysArray;
            },

            closeDatepicker() {
                this.endToShow = '';
                this.showDatepicker = false;
            }
        }
    }
</script>
@endpush
