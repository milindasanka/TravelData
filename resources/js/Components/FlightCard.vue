<template>
    <div
        class="bg-white sm:rounded-xl shadow-md p-3 sm:p-4 border border-gray-200 hover:shadow-xl transition-shadow duration-300">
        <!-- Mobile Layout -->
        <div class="block md:hidden">
            <!-- Top Section: Airline Info -->
            <div class="flex items-center justify-between mb-3 pb-3 border-b border-gray-200">
                <div class="flex items-center gap-2">
                    <div class="relative w-10 h-10 flex-shrink-0 bg-gray-50 rounded-lg p-1">
                        <img :src="getAirlineLogo(firstSegment.flightCode)"
                             :alt="getAirlineName(firstSegment.flightCode)" class="w-full h-full object-contain"
                             @error="handleImageError" />
                        <div
                            class="absolute inset-0 w-full h-full rounded-lg bg-gray-50 items-center justify-center hidden">
                            <span class="material-icons text-gray-400 text-lg">flight</span>
                        </div>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-gray-800">
                            {{ getAirlineName(firstSegment.flightCode) }}
                        </p>
                        <p class="text-[10px] text-gray-500">
                            {{ firstSegment.flightCode }}
                        </p>
                        <p v-if="fareFamily" class="text-[10px] font-bold text-pink-600 mt-0.5">
                            {{ fareFamily }}
                        </p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-lg font-bold text-pink-700">
                        <template v-if="pricingError">
                            <span class="text-red-600 text-xs font-normal">{{ pricingError }}</span>
                        </template>
                        <template v-else-if="!price?.finalPrice && !price?.basicPrice">
                            <span class="animate-pulse text-gray-400 text-sm">Loading...</span>
                        </template>
                        <template v-else>
                            {{ formatCurrency(price?.basicPrice || price?.finalPrice || 0) }}
                        </template>
                    </p>
                    <!-- <p class="text-[10px] text-gray-500">Round-trip</p> -->
                </div>
            </div>

            <!-- Flight Route -->
            <div class="flex items-center justify-between mb-3">
                <!-- Departure -->
                <div class="flex-1 text-left">
                    <p class="text-2xl font-bold text-gray-900">
                        {{ firstSegment.departureTime?.split(",")[1] || "" }}
                    </p>
                    <p class="text-sm font-semibold text-pink-700 mt-1">
                        {{ firstSegment.departureAirport }}
                    </p>
                    <p class="text-xs text-gray-500">
                        {{
                            formatMobileDate(
                                firstSegment.departureTime?.split(",")[0]
                            )
                        }}
                    </p>
                </div>

                <!-- Duration & Transfer -->
                <div class="flex-1 flex flex-col items-center px-2">
                    <p class="text-xs text-gray-600 font-medium mb-1">
                        {{ totalDuration }}
                    </p>
                    <div class="w-full relative flex items-center">
                        <div class="w-2 h-2 bg-pink-700 rounded-full z-10"></div>
                        <div class="flex-1 h-[2px] bg-gradient-to-r from-pink-700 to-blue-500 relative">
                            <div v-if="hasTransfers"
                                 class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
                                <div class="w-3 h-3 bg-blue-500 rounded-full border-2 border-white"></div>
                            </div>
                        </div>
                        <div class="w-2 h-2 bg-blue-500 rounded-full z-10"></div>
                    </div>
                    <button v-if="hasTransfers" @click="toggleTransferPopover"
                            class="mt-2 text-[10px] text-blue-600 font-semibold bg-blue-50 px-2 py-1 rounded-full flex items-center gap-1 hover:bg-blue-100 transition-colors">
                        <span>{{ transferText }}</span>
                        <span class="material-icons" style="font-size: 12px">info</span>
                    </button>
                    <span v-else class="text-[10px] text-green-600 font-medium mt-2 bg-green-50 px-2 py-1 rounded-full">
                        Nonstop
                    </span>
                </div>

                <!-- Arrival -->
                <div class="flex-1 text-right relative">
                    <span v-if="
                        getDayDifference(
                            firstSegment.departureTime.split(',')[0],
                            lastSegment.arrivalTime.split(',')[0]
                        ) > 0
                    "
                          class="absolute -top-2 right-0 text-[10px] font-bold text-orange-600 bg-orange-50 px-2 py-0.5 rounded-full">
                        +{{
                            getDayDifference(
                                firstSegment.departureTime.split(",")[0],
                                lastSegment.arrivalTime.split(",")[0]
                            )
                        }}d
                    </span>
                    <p class="text-2xl font-bold text-gray-900">
                        {{ lastSegment.arrivalTime?.split(",")[1] || "" }}
                    </p>
                    <p class="text-sm font-semibold text-blue-600 mt-1">
                        {{ lastSegment.arrivalAirport }}
                    </p>
                    <p class="text-xs text-gray-500">
                        {{
                            formatMobileDate(
                                lastSegment.arrivalTime?.split(",")[0]
                            )
                        }}
                    </p>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-2 mt-3 pt-3 border-t border-gray-200">
                <div class="flex-1 flex flex-col gap-2">
                    <label
                        class="flex items-center justify-center gap-2 cursor-pointer text-[10px] text-gray-600 bg-gray-50 border border-gray-200 py-2 rounded-lg hover:bg-gray-100 transition-all">
                        <input type="checkbox" :checked="isSelected" @change="$emit('select-change', !isSelected)"
                               class="rounded border-gray-300 text-pink-600 focus:ring-pink-500 w-3.5 h-3.5" />
                        <span class="font-semibold uppercase tracking-wider">Quote</span>
                    </label>
                </div>
                <button @click="togglePopover"
                        class="flex-1 bg-gray-100 text-gray-700 py-2.5 rounded-lg font-semibold text-sm hover:bg-gray-200 transition-colors flex items-center justify-center gap-1">
                    <span class="material-icons text-base">receipt</span>
                    Details
                </button>
                <button @click="toggleExpand(props.flightIndex)"
                        class="flex-1 bg-gradient-to-r from-pink-600 to-pink-700 text-white py-2.5 rounded-lg font-semibold text-sm hover:from-pink-700 hover:to-pink-800 transition-all shadow-md">
                    Select
                </button>
            </div>
        </div>

        <!-- Desktop Layout -->
        <div class="hidden md:flex md:justify-between gap-6">
            <!-- Flight Info -->
            <div class="flex flex-col justify-center gap-6 flex-1 w-full">
                <div class="flex flex-row justify-between items-center w-full text-center">
                    <!-- Flight code -->
                    <div class="flex flex-col w-20 items-center justify-center pr-2 text-center">
                        <div class="relative w-16 h-10 flex-shrink-0 bg-gray-50 rounded-lg p-1">
                            <img :src="getAirlineLogo(firstSegment.flightCode)"
                                 :alt="getAirlineName(firstSegment.flightCode)" class="w-full h-full object-contain"
                                 @error="handleImageError" />
                            <div
                                class="absolute inset-0 w-full h-full rounded-lg bg-gray-50 items-center justify-center hidden">
                                <span class="material-icons text-gray-400 text-lg">flight</span>
                            </div>
                        </div>
                        <span class="text-xs text-gray-600 mt-1 font-medium">{{
                                firstSegment.flightCode
                            }}</span>
                        <span v-if="fareFamily"
                              class="text-[10px] font-bold text-pink-600 mt-1 bg-pink-50 px-1.5 py-0.5 rounded">
                            {{ fareFamily }}
                        </span>
                    </div>

                    <!-- Departure -->
                    <div class="flex flex-col flex-1 items-center text-center px-10">
                        <span class="text-xl font-bold text-gray-900">{{
                                firstSegment.departureTime?.split(",")[1] || ""
                            }}</span>
                        <span class="text-xs text-gray-500 mt-1">{{
                                formatMobileDate(
                                    firstSegment.departureTime?.split(",")[0]
                                )
                            }}</span>
                        <span class="text-base font-semibold text-pink-700 mt-1">{{ firstSegment.departureAirport || ""
                            }}</span>
                    </div>

                    <!-- Duration with Transfer Info -->
                    <div class="flex flex-col items-center w-80 mx-auto">
                        <span class="text-xs text-gray-600 font-medium mb-2">{{
                                totalDuration
                            }}</span>

                        <div class="flex items-center w-full my-1">
                            <div class="w-2.5 h-2.5 bg-pink-700 rounded-full"></div>
                            <div class="flex-1 h-[2px] bg-gradient-to-r from-pink-700 to-blue-500 relative">
                                <div v-if="hasTransfers"
                                     class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
                                    <div class="w-3 h-3 bg-blue-500 rounded-full border-2 border-white"></div>
                                </div>
                            </div>
                            <div class="w-2.5 h-2.5 bg-blue-500 rounded-full"></div>
                        </div>

                        <div v-if="hasTransfers"
                             class="text-xs text-main mt-2 cursor-pointer hover:underline flex items-center gap-1 font-semibold"
                             @mouseenter="onTriggerMouseEnter" @mouseleave="onTriggerMouseLeave"
                             @click="toggleTransferPopover" ref="transferButton">
                            <span>{{ transferText }}</span>
                            <!-- <span class="material-icons text-sm">info</span> -->
                        </div>
                        <span v-else
                              class="text-xs text-green-600 font-semibold mt-2 bg-green-50 px-3 py-1 rounded-full">Nonstop</span>
                    </div>

                    <!-- Arrival -->
                    <div class="relative flex flex-col flex-1 items-center text-center px-8">
                        <div class="relative">
                            <span v-if="
                                getDayDifference(
                                    firstSegment.departureTime.split(
                                        ','
                                    )[0],
                                    lastSegment.arrivalTime.split(',')[0]
                                ) > 0
                            "
                                  class="absolute -top-1 -right-8 text-xs font-bold text-orange-600 bg-orange-50 px-2 py-0.5 rounded-full">
                                +{{
                                    getDayDifference(
                                        firstSegment.departureTime.split(
                                            ","
                                        )[0],
                                        lastSegment.arrivalTime.split(",")[0]
                                    )
                                }}
                            </span>

                            <span class="text-xl font-bold text-gray-900">
                                {{
                                    lastSegment.arrivalTime?.split(",")[1] || ""
                                }}
                            </span>
                        </div>

                        <span class="text-xs text-gray-500 mt-1">
                            {{
                                formatMobileDate(
                                    lastSegment.arrivalTime?.split(",")[0]
                                )
                            }}
                        </span>

                        <span class="text-base font-semibold text-blue-600 mt-1">
                            {{ lastSegment.arrivalAirport || "" }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Price & Actions -->
            <div class="flex flex-col justify-center items-end min-w-[180px]">
                <div class="text-right cursor-pointer pb-2" @mouseenter="onPriceTriggerMouseEnter"
                     @mouseleave="onPriceTriggerMouseLeave" @click="togglePricePopover">
                    <span class="text-xs text-gray-500" v-if="!pricingError">Per Person</span>

                    <span class="block text-2xl font-bold text-pink-700">
                        <template v-if="pricingError">
                            <span class="flex flex-col items-end gap-0.5">
                                <span class="material-icons text-red-400 text-base">error_outline</span>
                                <span class="text-red-500 text-xs font-medium leading-tight">{{ pricingError }}</span>
                            </span>
                        </template>
                        <template v-else-if="isLoadingPricing || (!price?.finalPrice && !price?.passengerDetails)">
                            <span class="animate-pulse text-gray-400">Loading...</span>
                        </template>
                        <template v-else>
                            {{ getAdultTicketPrice(price.passengerDetails) }}
                        </template>
                    </span>
                </div>

                <div class="flex flex-col gap-2 w-full">
                    <!-- <button
                        class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-200 text-sm font-semibold transition-colors">
                        Quote
                    </button> -->

                    <!-- <button @click="toggleExpand(props.flightIndex)"
                        class="bg-gradient-to-r from-pink-600 to-pink-700 text-white px-4 py-2 rounded-lg hover:from-pink-700 hover:to-pink-800 text-sm font-semibold shadow-md transition-all">
                        Select
                    </button> -->
                    <div class="flex gap-2">
                        <OutlineButton v-if="!isBookmarkedView" @click="saveBookmark" title="Save to Bookmarks">
                            <span class="material-icons text-lg">bookmark_add</span>
                        </OutlineButton>
                        <PrimaryButton class="w-full" @click="toggleExpand(props.flightIndex)">
                            Select
                        </PrimaryButton>
                    </div>

                    <div class="w-full mt-2">
                        <label
                            class="flex items-center justify-center gap-2 cursor-pointer text-[10px] text-gray-600 bg-gray-50 border border-gray-200 py-1.5 rounded-lg hover:bg-gray-100 transition-all">
                            <input type="checkbox" :checked="isSelected" @change="$emit('select-change', !isSelected)"
                                   class="rounded border-gray-300 text-pink-600 focus:ring-pink-500 w-3.5 h-3.5" />
                            <span class="font-semibold uppercase tracking-wider">Include in Quote</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Transfer Details Popover - Enhanced Mobile Design -->
    <Popover ref="transferPopover">
        <div class="p-4 max-w-xs w-screen mx-auto" @mouseenter="onPopoverMouseEnter" @mouseleave="onPopoverMouseLeave">
            <div class="flex items-center gap-2 mb-4 pb-3 border-b border-gray-200">
                <div class="w-8 h-8 bg-pink-100 rounded-full flex items-center justify-center">
                    <span class="material-icons text-pink-700 text-lg">flight_takeoff</span>
                </div>
                <h3 class="font-bold text-base text-gray-800">
                    Flight Route Details
                </h3>
            </div>

            <div class="space-y-1">
                <div v-for="(segment, index) in flightInfo" :key="index">
                    <!-- Departure -->
                    <div class="flex items-start gap-3">
                        <div class="flex flex-col items-center pt-1">
                            <div class="w-3 h-3 rounded-full bg-pink-700 shadow-sm"></div>
                            <div v-if="index < flightInfo.length"
                                 class="w-0.5 h-36 bg-gradient-to-b from-pink-700 to-gray-300"></div>
                        </div>
                        <div class="flex-1 pb-2">
                            <div class="flex items-baseline gap-2 mb-1">
                                <span class="font-bold text-base text-gray-900">{{
                                        segment.departureTime?.split(",")[1] ||
                                        ""
                                    }}</span>
                                <span class="text-sm font-semibold text-pink-700">{{ segment.departureAirport }}</span>
                            </div>
                            <div class="text-xs text-gray-500 mb-2">
                                {{ getAirportName(segment.departureAirport) }}
                            </div>

                            <!-- Flight Info Card -->
                            <div
                                class="flex items-center gap-2 text-xs bg-gradient-to-r from-gray-50 to-pink-50 p-2.5 rounded-lg border border-gray-200 mb-2">
                                <div class="relative w-8 h-8 flex-shrink-0 bg-white rounded-md p-1 shadow-sm">
                                    <img :src="getAirlineLogo(segment.flightCode)
                                        " :alt="getAirlineName(segment.flightCode)
                                            " class="w-full h-full object-contain" @error="handleImageError" />
                                    <div
                                        class="absolute inset-0 w-full h-full rounded-md bg-white items-center justify-center hidden">
                                        <span class="material-icons text-gray-400 text-sm">flight</span>
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <p class="font-semibold text-gray-800">
                                        {{ segment.flightCode }}
                                    </p>
                                    <p class="text-[10px] text-gray-600">
                                        Flight time: {{ segment.duration }}
                                    </p>
                                </div>
                                <div class="material-icons text-gray-400 text-base">
                                    flight
                                </div>
                            </div>

                            <!-- Arrival of this segment -->
                            <div class="flex items-baseline gap-2">
                                <span class="font-bold text-base text-gray-900">{{
                                        segment.arrivalTime?.split(",")[1] || ""
                                    }}</span>
                                <span class="text-sm font-semibold text-blue-600">{{ segment.arrivalAirport }}</span>
                            </div>
                            <div class="text-xs text-gray-500">
                                {{ getAirportName(segment.arrivalAirport) }}
                            </div>
                        </div>
                    </div>

                    <!-- Transfer info between segments -->
                    <div v-if="index < flightInfo.length - 1" class="flex items-start gap-3 my-3">
                        <div class="flex flex-col items-center pt-1">
                            <div class="w-3 h-3 mt-1.5 rounded-full border-2 border-main bg-white shadow-sm"></div>
                        </div>
                        <div class="flex-1">
                            <!-- <div class="bg-gradient-to-r from-pink-50 to-pink-100 p-3 rounded-lg border border-blue-200 shadow-sm"> -->
                            <div class="flex items-center gap-2">
                                <span class="material-icons text-main text-sm">schedule</span>
                                <div class="flex-1">
                                    <p class="text-xs font-bold text-main">
                                        Transfer in {{ segment.arrivalAirport }}
                                    </p>
                                    <p class="text-[10px] text-main">
                                        Layover:
                                        {{
                                            getTransferDuration(
                                                segment,
                                                flightInfo[index + 1]
                                            )
                                        }}
                                    </p>
                                </div>
                            </div>
                            <!-- </div> -->
                        </div>
                    </div>
                </div>
            </div>

            <!-- Close Button for Mobile -->
            <button @click="transferPopover.hide()"
                    class="mt-4 w-full bg-gray-100 text-gray-700 py-2.5 rounded-lg font-semibold text-sm hover:bg-gray-200 transition-colors md:hidden">
                Close
            </button>
        </div>
    </Popover>

    <!-- Expandable Section -->
    <transition name="fade">
        <form @submit.prevent="submitForm">
            <div v-if="isExpanded"
                 class="bg-gradient-to-b from-gray-50 to-white rounded-xl shadow-lg p-3 sm:p-4 mb-4 border border-gray-200"
                 :style="{ maxWidth: screenWidth + 'px', marginTop: '-8px' }">
                <h3 class="text-sm font-bold text-gray-800 mb-3 flex items-center gap-2">
                    <span class="material-icons text-pink-700">local_offer</span>
                    Available Fares
                </h3>

                <div class="w-full overflow-x-auto pb-2 -mx-2 px-2">
                    <div class="flex space-x-3">
                        <div v-for="(fare, index) in fares" :key="index"
                             class="flex-shrink-0 bg-white rounded-xl p-4 flex flex-col justify-between border-2 border-gray-200 hover:border-pink-300 transition-all shadow-md hover:shadow-lg w-50">
                            <!-- Title with Badge -->
                            <div class="flex items-center justify-between mb-3">
                                <h3 class="font-bold text-base text-gray-900">
                                    <!-- {{ fare.fareFamily?.name || fare.type }} -->
                                    {{ fare.type }} Class {{
                                        fare.rbd ? ` (${fare.rbd})` : ""
                                    }}
                                </h3>
                                <div v-if="index === 0"
                                     class="bg-pink-100 text-pink-700 text-xs font-semibold px-2 py-1 rounded-full">
                                    Recommend
                                </div>
                                <div v-else
                                     class="bg-gray-100 text-gray-600 text-xs font-semibold px-2 py-1 rounded-full">
                                    {{ fare.type }}
                                </div>
                            </div>

                            <!-- Fare Details List -->
                            <div class="space-y-2 mb-3">
                                <!-- Cabin/Class Type -->
                                <!-- <div class="flex items-center gap-2 text-xs text-gray-700">
                                    <span
                                        class="material-icons text-pink-600 text-sm">airline_seat_recline_normal</span>
                                    <span>{{ fare.type }} Class{{
                                        fare.rbd ? ` (${fare.rbd})` : ""
                                        }}</span>
                                </div> -->

                                <!-- Fare Basis -->
                                <!-- <div class="flex items-center gap-2 text-xs text-gray-700" v-if="fare.fareBasis">
                                    <span class="material-icons text-pink-600 text-sm">confirmation_number</span>
                                    <span>Fare: {{ fare.fareBasis }}</span>
                                </div> -->

                                <!-- Checked Baggage -->
                                <!-- <div class="flex items-center gap-2 text-xs text-gray-700">
                                    <span class="material-icons text-pink-600 text-sm">luggage</span>
                                    <span>Checked:
                                        {{
                                            fare.baggage?.checked ||
                                            "Contact airline"
                                        }}</span>
                                </div> -->

                                <!-- Carry-on Baggage -->
                                <!-- <div class="flex items-center gap-2 text-xs text-gray-700" v-if="fare.baggage?.carry">
                                    <span class="material-icons text-pink-600 text-sm">backpack</span>
                                    <span>Carry-on:
                                        {{ fare.baggage.carry }}</span>
                                </div> -->

                                <!-- Dynamic Pricing Messages from API -->
                                <!-- <template v-if="
                                    fare.pricingMessages &&
                                    fare.pricingMessages.length > 0
                                ">
                                    <div v-for="(
msg,
    msgIndex
                                    ) in fare.pricingMessages" :key="msgIndex"
                                        class="flex items-start gap-2 text-xs text-gray-700">
                                        <span class="material-icons text-pink-600 text-sm mt-0.5">
                                            {{
                                                getPricingMessageIcon(
                                                    msg.category
                                                )
                                            }}
                                        </span>
                                        <div>
                                            <span class="font-medium">{{ msg.category }}:</span>
                                            <span class="ml-1">{{
                                                msg.description
                                            }}</span>
                                            <span v-if="msg.amount" class="ml-1 text-pink-600 font-medium">
                                                ({{ msg.currency }}
                                                {{ formatNumber(msg.amount) }})
                                            </span>
                                        </div>
                                    </div>
                                </template> -->

                                <!-- Fallback when no pricing messages -->
                                <!-- <div v-else-if="
                                    !fare.rules?.changeFee &&
                                    !fare.rules?.cancelFee
                                " class="flex items-center gap-2 text-xs text-gray-500">
                                    <span class="material-icons text-gray-400 text-sm">info</span>
                                    <span>Contact airline for fare rules</span>
                                </div> -->

                                <!-- Legacy rules fallback (backward compatibility) -->
                                <!-- <template v-else>
                                    <div class="flex items-center gap-2 text-xs text-gray-700" v-if="
                                        fare.rules?.changeFee &&
                                        isValidChangeFee(
                                            fare.rules.changeFee
                                        )
                                    ">
                                        <span class="material-icons text-pink-600 text-sm">swap_horiz</span>
                                        <span>Change Fee:
                                            {{
                                                formatChangeFee(
                                                    fare.rules.changeFee
                                                )
                                            }}</span>
                                    </div>
                                    <div class="flex items-center gap-2 text-xs text-gray-700"
                                        v-if="fare.rules?.services">
                                        <span class="material-icons text-pink-600 text-sm">schedule</span>
                                        <span>{{ fare.rules.services }}</span>
                                    </div>
                                </template> -->
                                <div class='space-y-4 bg-white text-xs'>
                                    <div v-if="fare.parsedRules?.fareRules" class="space-y-4 bg-white text-sm">
                                        <h4 class="font-bold text-gray-800 mb-2 flex items-center gap-1">
                                            <span class="material-icons text-pink-600 text-[18px]">gavel</span>
                                            Fare Rules & Conditions
                                        </h4>
                                        <ul class="space-y-3 ml-1 text-gray-700">

                                            <li class="flex items-start gap-3">
                                                <span
                                                    class="material-icons text-gray-600 text-[14px] mt-0.5">free_cancellation</span>
                                                <span class="font-medium min-w-[80px]">Cancel:</span>
                                                <span class="text-gray-600 flex-1 leading-snug">{{
                                                        formatRefundText(fare.parsedRules.fareRules.cancellation) || 'N/A'
                                                    }}</span>
                                            </li>
                                            <li class="flex items-start gap-3">
                                                <span
                                                    class="material-icons text-gray-600 text-[14px] mt-0.5">edit_calendar</span>
                                                <span class="font-medium min-w-[80px]">Change:</span>
                                                <span class="text-gray-600 flex-1 leading-snug">{{
                                                        formatRefundText(fare.parsedRules.fareRules.change) || 'N/A'
                                                    }}</span>
                                            </li>
                                            <li class="flex items-start gap-3">
                                                <span
                                                    class="material-icons text-gray-600 text-[14px] mt-0.5">person_off</span>
                                                <span class="font-medium min-w-[80px]">No-show:</span>
                                                <span class="text-gray-600 flex-1 leading-snug">{{
                                                        formatRefundText(fare.parsedRules.fareRules.noShow) || 'N/A'
                                                    }}</span>
                                            </li>

                                            <!-- <li v-if="fare.parsedRules.fareRules.stopovers && fare.parsedRules.fareRules.stopovers !== 'Not specified'"
                                                class="flex items-start gap-3">
                                                <span
                                                    class="material-icons text-gray-600 text-[14px] mt-0.5">transfer_within_a_station</span>
                                                <span class="font-medium min-w-[80px]">Stopovers:</span>
                                                <span class="text-gray-600 flex-1 leading-snug">{{
                                                    fare.parsedRules.fareRules.stopovers }}</span>
                                            </li> -->

                                            <li v-if="fare.parsedRules.fareRules.maxStay && fare.parsedRules.fareRules.maxStay !== 'Not specified'"
                                                class="flex items-start gap-3">
                                                <span
                                                    class="material-icons text-gray-600 text-[14px] mt-0.5">schedule</span>
                                                <span class="font-medium min-w-[80px]">Max Stay:</span>
                                                <span class="text-gray-600 flex-1 leading-snug">{{
                                                        fare.parsedRules.fareRules.maxStay }}</span>
                                            </li>

                                            <li v-if="fare.parsedRules.fareRules.travelRestrictions && fare.parsedRules.fareRules.travelRestrictions !== 'Not specified'"
                                                class="flex items-start gap-3">
                                                <span
                                                    class="material-icons text-gray-600 text-[14px] mt-0.5">flight_takeoff</span>
                                                <span class="font-medium min-w-[80px]">Travel Rest.:</span>
                                                <span class="text-gray-600 flex-1 leading-snug text-xs">{{
                                                        fare.parsedRules.fareRules.travelRestrictions }}</span>
                                            </li>

                                            <!-- <li v-if="fare.parsedRules.fareRules.salesRestrictions && fare.parsedRules.fareRules.salesRestrictions !== 'Not specified'"
                                                class="flex items-start gap-3">
                                                <span
                                                    class="material-icons text-gray-600 text-[14px] mt-0.5">info</span>
                                                <span class="font-medium min-w-[80px]">Sales Rest.:</span>
                                                <span class="text-gray-600 flex-1 leading-snug text-xs">{{
                                                    fare.parsedRules.fareRules.salesRestrictions }}</span>
                                            </li> -->
                                        </ul>
                                    </div>

                                    <div v-if="fare.parsedRules?.baggage && fare.parsedRules.baggage.length > 0">
                                        <h4 class="font-bold text-sm text-gray-800 mb-2 flex items-center gap-1">
                                            <span class="material-icons text-pink-600 text-[18px]">luggage</span>
                                            Baggage Allowance
                                        </h4>
                                        <ul class="space-y-2 ml-1 text-gray-700">
                                            <li v-for="(bag, bIdx) in fare.parsedRules.baggage" :key="bIdx"
                                                class="flex items-center gap-3">
                                                <span class="material-icons text-gray-600 text-[14px]">luggage</span>
                                                <div
                                                    class="flex-1 flex justify-between pb-1 border-b border-gray-100 last:border-0">
                                                    <span class="text-gray-600">{{ bag.segment }}</span>
                                                    <span class="font-bold text-gray-900">{{ bag.allowance }}</span>
                                                </div>
                                            </li>
                                            <li class="flex items-center gap-3">
                                                <span class="material-icons text-gray-600 text-[14px]">luggage</span>
                                                <div
                                                    class="flex-1 flex justify-between pb-1 border-b border-gray-100 last:border-0">
                                                    <span class="text-gray-600 text-sm">Carry on baggage</span>
                                                    <span class="font-bold text-gray-900">7 KG</span>
                                                </div>
                                            </li>
                                        </ul>

                                    </div>

                                    <div v-if="fare.parsedRules?.warnings && fare.parsedRules.warnings.length > 0">
                                        <h4 class="font-bold text-orange-600 mb-2 flex items-center gap-1">
                                            <span class="material-icons text-orange-600 text-[18px]">warning</span>
                                            Important Notices
                                        </h4>
                                        <ul class="space-y-1.5 ml-1 text-gray-700 list-disc pl-4">
                                            <li v-for="(warning, wIdx) in fare.parsedRules.warnings" :key="wIdx">
                                                {{ warning }}
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <!-- Price -->
                            <div class="mb-3">
                                <!-- <div class="text-2xl font-bold text-pink-700">
                                    <template v-if="pricingError">
                                        <span class="text-red-600 text-sm font-normal">{{ pricingError }}</span>
                                    </template>
                                    <template v-else-if="isLoadingPricing || !fare.price">
                                        <span class="animate-pulse text-gray-400">Loading...</span>
                                    </template>
                                    <template v-else>
                                        {{ formatCurrency(fare.price) }}
                                    </template>
                                </div> -->
                                <div v-if="fare.passengerDetails?.length" class="mt-2 mb-3">
                                    <div class="space-y-1">
                                        <div v-for="(pax, pIdx) in fare.passengerDetails.filter(p => p.passengerType === 'Adult')"
                                             :key="pIdx" class="flex flex-col text-[11px] text-gray-600">
                                            <span>Per {{ pax.passengerType }}</span>
                                            <span class="text-2xl font-bold text-pink-700">
                                                {{ formatCurrency(pax.finalPrice) }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <!-- <span class="text-xs font-medium text-gray-600">Total for {{
                                    (fare.passengerDetails && fare.passengerDetails.length > 0)
                                        ? fare.passengerDetails.reduce((acc, p) => acc + p.qty, 0)
                                        : (price.passengerDetails && price.passengerDetails.length > 0)
                                            ? price.passengerDetails.reduce((acc, p) => acc + p.qty, 0)
                                            : ((searchParams.adults || 0) + (searchParams.children || 0) + (searchParams.infants
                                                ||
                                    0)) || 1
                                    }} travelers</span> -->
                            </div>

                            <!-- Action -->
                            <PrimaryButton type="submit" :disabled="pricingError || isLoadingPricing || !fare.price"
                                           @click="
        bookNow(
            fare,
            flightInfo,
            fare.passengerDetails || price.passengerDetails || [],
            {
                ...price,
                finalPrice: fare.price,
                passengerDetails: fare.passengerDetails || price.passengerDetails
            }
        )
        "
                                           class="w-full font-semibold py-3 rounded-lg shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2"
                                           :class="pricingError || isLoadingPricing || !fare.price ? 'bg-gray-400 text-gray-200 cursor-not-allowed border-none' : 'bg-gradient-to-r from-pink-600 to-pink-700 hover:from-pink-700 hover:to-pink-800 text-white'">

                                <!-- 👇 Debug block: remove after fixing -->
                                <template v-if="true">
                                    {{ console.log('[BookBtn] pricingError:', pricingError, '| isLoadingPricing:', isLoadingPricing, '| fare.price:', fare.price) }}
                                </template>

                                <span>{{ pricingError ? 'Price Unavailable' : (isLoadingPricing || !fare.price ?
                                    'Loading...' : 'Book Now') }}</span>
                                <span class="material-icons text-lg"
                                      v-if="!(pricingError || isLoadingPricing || !fare.price)">arrow_forward</span>
                            </PrimaryButton>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </transition>

    <!-- Breakdown prices - Enhanced Mobile Design -->
    <Popover ref="pricePopover">
        <div class="max-w-xs w-screen mx-auto" @mouseenter="onPricePopoverMouseEnter"
             @mouseleave="onPricePopoverMouseLeave">
            <div class="border-b border-gray-100 flex justify-between items-center">
                <h3 class="font-bold text-gray-800">Price Breakdown</h3>
            </div>
            <div v-for="(passenger, index) in price.passengerDetails" :key="index"
                 class="mb-3 py-3 bg-gray-50 rounded-lg p-2">
                <div class="flex justify-between items-center mb-2 pb-2 border-b border-gray-200">
                    <span class="text-sm font-bold text-gray-800">{{ passenger.passengerType }} Ticket</span>
                    <span class="text-sm font-bold text-pink-700">{{
                            formatCurrency(
                                passenger.finalPrice ??
                                passenger.totalFareAmount
                            )
                        }}
                        × {{ passenger.qty }}</span>
                </div>
                <div class="space-y-1.5 text-xs">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Base Fare</span>
                        <span class="text-gray-800 font-medium">{{
                                formatCurrency(passenger.netFareAmount)
                            }}</span>
                    </div>
                    <div class="flex justify-between" v-if="(passenger.airlineCommission ?? 0) > 0">
                        <span class="text-gray-600">Com ({{
                                passenger.airlineCommissionPercent ??
                                price.airlineCommissionPercent ??
                                0
                            }}%)</span>
                        <span class="text-green-600 font-medium">-
                            {{
                                formatCurrency(passenger.airlineCommission)
                            }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Markup</span>
                        <span class="text-gray-800 font-medium">{{
                                formatCurrency(passenger.businessMarkup ?? 0)
                            }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Taxes & Fees</span>
                        <span class="text-gray-800 font-medium">{{
                                formatCurrency(passenger.totalTaxAmount)
                            }}</span>
                    </div>
                </div>
            </div>

            <!-- Total -->
            <div class="items-center text-center mt-4 p-2 bg-main rounded-md shadow-md">
                <!-- <span class="font-bold text-base text-white">Total Price</span> -->
                <span class="font-bold text-xl text-white">{{
                        formatCurrency(price.finalPrice)
                    }}</span>
            </div>
        </div>
    </Popover>
</template>

<script setup>
import { ref, computed, h, onMounted, onUnmounted, toRefs, watch } from "vue";
import { Head, useForm, router } from "@inertiajs/vue3";
import { useToast } from "primevue/usetoast";

import Popover from "primevue/popover";
import airlinesData from "@/data/airlines.json";
import OutlineButton from "@/Components/OutlineButton.vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";

const props = defineProps({
    flightInfo: Array,
    price: Object,
    flightIndex: Number,
    pricingRules: {
        type: Object,
        default: null,
    },
    isExpanded: {
        type: Boolean,
        default: false,
    },
    isSelected: {
        type: Boolean,
        default: false,
    },
    fareFamily: {
        type: String,
        default: null,
    },
    isBookmarkedView: {
        type: Boolean,
        default: false,
    },
    searchParams: {
        type: Object,
        default: () => ({}),
    },
    isLoadingPricing: {
        type: Boolean,
        default: false,
    },
    pricingError: {
        type: String,
        default: null,
    },
});

const emit = defineEmits(["toggle-expand", "select-change"]);

const { isExpanded } = toRefs(props);

// Computed properties
const firstSegment = computed(() => props.flightInfo?.[0] || {});
const lastSegment = computed(
    () => props.flightInfo?.[props.flightInfo.length - 1] || {}
);
const hasTransfers = computed(
    () => props.flightInfo && props.flightInfo.length > 1
);
const transferCount = computed(() =>
    Math.max(0, (props.flightInfo?.length || 0) - 1)
);

const transferText = computed(() => {
    if (!hasTransfers.value) return "";
    const count = transferCount.value;
    const transfers = props.flightInfo
        .slice(0, -1)
        .map((seg) => seg.arrivalAirport);
    const location = transfers[0];
    return count === 1
        ? `${count} Transfer in ${location}`
        : `${count} Transfers`;
});

const totalDuration = computed(() => {
    if (!props.flightInfo || props.flightInfo.length === 0) return "";

    if (props.flightInfo.length === 1) {
        return props.flightInfo[0].duration || "";
    }

    const first = props.flightInfo[0];
    const last = props.flightInfo[props.flightInfo.length - 1];

    const depTime = first.departureTime?.split(",")[1];
    const arrTime = last.arrivalTime?.split(",")[1];

    if (!depTime || !arrTime) return "";

    const [depH, depM] = depTime.split(":").map(Number);
    const [arrH, arrM] = arrTime.split(":").map(Number);

    let totalMinutes = arrH * 60 + arrM - (depH * 60 + depM);

    const dayDiff = getDayDifference(
        first.departureTime.split(",")[0],
        last.arrivalTime.split(",")[0]
    );
    totalMinutes += dayDiff * 24 * 60;

    const hours = Math.floor(totalMinutes / 60);
    const minutes = totalMinutes % 60;

    return `${hours}h ${minutes}m`;
});

const transferPopover = ref();
const transferButton = ref();

const toggleTransferPopover = (event) => {
    transferPopover.value.toggle(event);
};

const popoverTimer = ref(null);

const onTriggerMouseEnter = (event) => {
    if (popoverTimer.value) clearTimeout(popoverTimer.value);
    transferPopover.value.show(event);
};

const onTriggerMouseLeave = () => {
    popoverTimer.value = setTimeout(() => {
        transferPopover.value.hide();
    }, 200);
};

const onPopoverMouseEnter = () => {
    if (popoverTimer.value) clearTimeout(popoverTimer.value);
};

const onPopoverMouseLeave = () => {
    popoverTimer.value = setTimeout(() => {
        transferPopover.value.hide();
    }, 200);
};

const formatMobileDate = (dateStr) => {
    if (!dateStr || dateStr.length !== 6) return dateStr;
    const day = dateStr.slice(0, 2);
    const month = dateStr.slice(2, 4);
    const monthNames = [
        "JAN",
        "FEB",
        "MAR",
        "APR",
        "MAY",
        "JUN",
        "JUL",
        "AUG",
        "SEP",
        "OCT",
        "NOV",
        "DEC",
    ];
    return `${day} ${monthNames[parseInt(month) - 1]}`;
};

const getAirlineName = (flightCode) => {
    if (!flightCode) return "";
    const code = flightCode.substring(0, 2).toUpperCase();
    const airline = airlinesData.find((a) => a.iata_designator === code);
    return airline?.airline_name || flightCode;
};

const getAirportName = (code) => {
    const airportNames = {
        CMB: "CMB Bandaranaike International Airport",
        MLE: "MLE Velana International Airport T1",
        DXB: "DXB Dubai International Airport T3",
    };
    return airportNames[code] || code;
};

const getTransferDuration = (currentSeg, nextSeg) => {
    if (!currentSeg.arrivalTime || !nextSeg.departureTime) return "";

    const arrTime = currentSeg.arrivalTime.split(",")[1];
    const depTime = nextSeg.departureTime.split(",")[1];

    if (!arrTime || !depTime) return "";

    const [arrH, arrM] = arrTime.split(":").map(Number);
    const [depH, depM] = depTime.split(":").map(Number);

    let minutes = depH * 60 + depM - (arrH * 60 + arrM);
    if (minutes < 0) minutes += 24 * 60;

    const hours = Math.floor(minutes / 60);
    const mins = minutes % 60;

    return `${hours}h ${mins}m`;
};

const expandedFlightIndex = ref(null);
let fares = ref([]);

onMounted(() => {
    window.addEventListener("resize", updateWidth);
});

onUnmounted(() => {
    window.removeEventListener("resize", updateWidth);
});

const screenWidth = ref(window.innerWidth);
const updateWidth = () => {
    screenWidth.value = window.innerWidth;
};

const pricePopover = ref();
const pricePopoverTimer = ref(null);

function togglePricePopover(event) {
    pricePopover.value.toggle(event);
}

const onPriceTriggerMouseEnter = (event) => {
    if (pricePopoverTimer.value) clearTimeout(pricePopoverTimer.value);
    pricePopover.value.show(event);
};

const onPriceTriggerMouseLeave = () => {
    pricePopoverTimer.value = setTimeout(() => {
        pricePopover.value.hide();
    }, 200);
};

const onPricePopoverMouseEnter = () => {
    if (pricePopoverTimer.value) clearTimeout(pricePopoverTimer.value);
};

const onPricePopoverMouseLeave = () => {
    pricePopoverTimer.value = setTimeout(() => {
        pricePopover.value.hide();
    }, 200);
};

// Add watcher to update fares when price or pricingRules change (e.g. after background pricing)
watch(
    () => [props.price, props.pricingRules],
    () => {
        // Only update if expanded, or if we want to keep it in sync
        // For simplicity, we update it whenever props change
        if (isExpanded.value) {
            populateFares();
        }
    },
    { deep: true }
);

const populateFares = () => {
    fares.value = [];

    if (props.price?.fares && props.price.fares.length > 0) {
        fares.value = props.price.fares.map(f => ({
            ...f,
            showDetails: false,
            // Handles both JSON structures:
            // Type 1: f.price exists directly
            // Type 2: uses f.totalFinalPrice or passengerDetails adult finalPrice
            price: f.price
                ?? f.totalFinalPrice
                ?? f.passengerDetails?.find(p => p.passengerType === 'Adult')?.finalPrice
                ?? f.passengerDetails?.[0]?.finalPrice
                ?? 0,
            passengerDetails: f.passengerDetails || props.price.passengerDetails || [],
            parsedRules: f.parsedRules || props.price?.parsedRules || null,
        }));
    } else {
        const defaultFareType = props.flightInfo?.[0]?.classType || "Economy";
        const segmentRbd = props.flightInfo?.[0]?.rbd || "Y";

        // Build basic passenger details from searchParams if price.passengerDetails is empty
        let basicPaxDetails = props.price?.passengerDetails || [];
        if (basicPaxDetails.length === 0 && props.searchParams) {
            if (props.searchParams.adults > 0) basicPaxDetails.push({ passengerType: 'Adult', qty: props.searchParams.adults });
            if (props.searchParams.children > 0) basicPaxDetails.push({ passengerType: 'Child', qty: props.searchParams.children });
            if (props.searchParams.infants > 0) basicPaxDetails.push({ passengerType: 'Infant', qty: props.searchParams.infants });
        }

        fares.value.push({
            type: defaultFareType,
            rbd: segmentRbd,
            fareFamily: props.price?.fareFamily || null,
            baggage: { checked: "N/A", carry: "N/A" },
            rules: { changeFee: "N/A", cancelFee: "N/A", services: "N/A" },
            price: props.price?.finalPrice || props.price?.basicPrice || 0,
            passengerDetails: basicPaxDetails,
            parsedRules: props.price?.parsedRules || null,
            showDetails: false,
        });
    }
};

const toggleExpand = (flightIndex) => {
    emit("toggle-expand", flightIndex);

    if (!isExpanded.value) {
        populateFares();
    }
};

const form = useForm({
    destinaion: "CMB",
    selectedFare: null,
    flightInfo: [],
});

const bookNow = (fare, flightInfo, passengerDetails, price) => {
    console.log("FlightCard: bookNow called");
    console.log("FlightCard: passengerDetails:", passengerDetails);

    localStorage.removeItem("tempBookingData");
    const tempBookingData = {
        fare: fare,
        flightInfo: flightInfo,
        passengerDetails: passengerDetails,
        price: price,
        pricingRules: props.pricingRules || null,
    };
    localStorage.setItem("tempBookingData", JSON.stringify(tempBookingData));

    // Debug logging
    console.log("=== BOOK NOW DEBUG ===");
    console.log("Selected fare:", fare);
    console.log("Fare rbd:", fare?.rbd);
    console.log("Fare type:", fare?.type);
    console.log("FlightInfo:", flightInfo);
    console.log("FlightInfo[0] rbd:", flightInfo?.[0]?.rbd);

    router.get("/flights/booking/confirm");
};

// Airline Logo Helpers
const getAirlineLogo = (airlineCode) => {
    if (!airlineCode) return "";
    const code = airlineCode.substring(0, 2).toUpperCase();
    return `https://images.kiwi.com/airlines/64/${code}.png`;
};

const handleImageError = (event) => {
    event.target.style.display = "none";
    event.target.nextElementSibling.style.display = "flex";
};

function getFlightImage(flightCode) {
    if (!flightCode) return "/images/AirLineImages/default.png";
    let flightCodeTmp = flightCode.substring(0, 2).toUpperCase();
    let airline = airlinesData.find((a) => a.iata_designator === flightCodeTmp);
    if (airline && airline.airline_name) {
        return `/images/AirLineImages/${airline.airline_name.replace(
            /\s+/g,
            ""
        )}.png`;
    }
    return "/images/AirLineImages/default.png";
}

function formatCurrency(value) {
    const currency = props.price?.currency || "LKR";
    return new Intl.NumberFormat("en-LK", {
        style: "currency",
        currency: currency,
        minimumFractionDigits: 2,
    }).format(value);
}

function getAdultTicketPrice(passengerDetails) {
    if (!passengerDetails || !passengerDetails.length) {
        return props.price?.finalPrice
            ? formatCurrency(props.price.finalPrice)
            : "Calculating...";
    }

    // Find Adult price
    const adultDetails =
        passengerDetails.find((p) => p.passengerType === "Adult") ||
        passengerDetails[0];
    const currency = props.price?.currency || "LKR";

    return new Intl.NumberFormat("en-LK", {
        style: "currency",
        currency: currency,
        minimumFractionDigits: 2,
    }).format(adultDetails.finalPrice);
}


function formatRefundText(text) {
    if (!text) return 'N/A';

    return text.replace(/LKR\s([\d,.]+)/, (match, amount) => {
        const num = parseFloat(amount.replace(/,/g, ''));
        const rounded = Math.ceil(num / 100) * 100;

        return 'LKR ' + rounded.toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    });
}

const submitForm = () => { };

function getDayDifference(departure, arrival) {
    if (!departure || !arrival) return 0;
    const parseDate = (str) => {
        if (str.length !== 6) return null;
        const day = str.slice(0, 2);
        const month = str.slice(2, 4);
        const year = "20" + str.slice(4, 6);
        return new Date(`${year}-${month}-${day}`);
    };
    const depDate = parseDate(departure);
    const arrDate = parseDate(arrival);
    if (!depDate || !arrDate || isNaN(depDate) || isNaN(arrDate)) return 0;
    const diffInDays = Math.floor((arrDate - depDate) / (1000 * 60 * 60 * 24));
    return diffInDays > 0 ? diffInDays : 0;
}

const isValidChangeFee = (fee) => {
    if (!fee) return false;
    return /\d/.test(fee);
};

const formatChangeFee = (fee) => {
    if (!fee) return "";
    const match = fee.match(/([\d,.]+)\s*([A-Za-z]+)/);
    if (!match) return fee;
    const [, numberPart, currency] = match;
    const number = parseFloat(numberPart.replace(/,/g, ""));
    const formattedNumber = number.toLocaleString(undefined, {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    });
    return `${currency} ${formattedNumber}`;
};

// Helper function to get appropriate icon for pricing message category
const getPricingMessageIcon = (category) => {
    const icons = {
        Penalty: "monetization_on",
        Ticketing: "event",
        Surcharge: "add_shopping_cart",
        "Advance Purchase": "schedule",
        "Minimum Stay": "date_range",
        "Maximum Stay": "date_range",
        Service: "check_circle",
        Info: "info",
    };
    return icons[category] || "info";
};

// Helper function to format numbers with proper separators
const formatNumber = (value) => {
    if (!value) return "";
    return new Intl.NumberFormat().format(parseFloat(value));
};

const toast = useToast();

const saveBookmark = () => {
    router.post(
        route("bookmarks.store"),
        {
            flight_data: { flightInfo: props.flightInfo, price: props.price },
            search_data: props.searchParams,
        },
        {
            preserveScroll: true,
            onSuccess: () => {
                toast.add({
                    severity: "success",
                    summary: "Saved",
                    detail: "Flight bookmarked successfully!",
                    life: 3000,
                });
            },
            onError: () => {
                toast.add({
                    severity: "error",
                    summary: "Error",
                    detail: "Could not bookmark this flight.",
                    life: 3000,
                });
            },
        }
    );
};
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
    transition: all 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
    opacity: 0;
    transform: translateY(-5px);
}
</style>
