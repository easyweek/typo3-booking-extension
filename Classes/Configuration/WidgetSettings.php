<?php

declare(strict_types=1);

namespace EasyWeek\EasyweekBooking\Configuration;

/**
 * The validated site settings of the booking widget.
 */
final readonly class WidgetSettings
{
    public const POSITIONS = ['right', 'left'];

    /**
     * Our own class: the widget styles its internal trigger class as the floating button.
     */
    public const TRIGGER_CLASS = 'easyweek-booking-button';

    public const LINK_CLASS = 'easyweek-booking-link';

    public function __construct(
        public BookingLink $link,
        public bool $floatingButton,
        public string $buttonText,
        public bool $showText,
        public string $position,
        public string $buttonBackground,
    ) {}

    /**
     * The options object for `new EasyWeekWidget()`.
     *
     * @return array{url: string, trigger: string, button?: array{text: string, showText: bool, position: string, background?: string}}
     */
    public function toWidgetOptions(): array
    {
        $options = ['url' => $this->link->url, 'trigger' => '.' . self::TRIGGER_CLASS];

        // Without "button" the widget shows no floating button, elements with our class still open the form.
        if ($this->floatingButton) {
            $options['button'] = [
                'text' => $this->buttonText,
                'showText' => $this->showText,
                'position' => $this->position,
            ];
            if ($this->buttonBackground !== '') {
                $options['button']['background'] = $this->buttonBackground;
            }
        }

        return $options;
    }
}
