<?php

declare(strict_types=1);

namespace Src\Domain\Offer\Enums;

enum OfferSalesStage: string
{
    case BudgetPriceIndication = 'budget_price_indication';
    case OfferCreatedNoSalesContext = 'offer_created_no_sales_context';
    case GeneralContractorHasOrder = 'general_contractor_has_order';
    case ExecutingCompanyHasOrderNoCompetitionInfo = 'executing_company_has_order_no_competition_info';
    case ExecutingCompanyHasOrderInCompetition = 'executing_company_has_order_in_competition';
    case VerbalOrderCommitment = 'verbal_order_commitment';
    case WrittenOrderReceived = 'written_order_received';

    public function label(): string
    {
        return match ($this) {
            self::BudgetPriceIndication => 'Budget offer / price indication',
            self::OfferCreatedNoSalesContext => 'Offer created, no knowledge of sales situation',
            self::GeneralContractorHasOrder => 'General contractor has the order',
            self::ExecutingCompanyHasOrderNoCompetitionInfo => 'Executing company has the order, no knowledge of competition',
            self::ExecutingCompanyHasOrderInCompetition => 'Executing company has the order, we are in competition',
            self::VerbalOrderCommitment => 'Verbal order commitment',
            self::WrittenOrderReceived => 'Written order received',
        };
    }

    public function percentage(): int
    {
        return match ($this) {
            self::BudgetPriceIndication => 5,
            self::OfferCreatedNoSalesContext => 20,
            self::GeneralContractorHasOrder => 40,
            self::ExecutingCompanyHasOrderNoCompetitionInfo => 50,
            self::ExecutingCompanyHasOrderInCompetition => 60,
            self::VerbalOrderCommitment => 80,
            self::WrittenOrderReceived => 100,
        };
    }

    public function sortOrder(): int
    {
        return match ($this) {
            self::BudgetPriceIndication => 1,
            self::OfferCreatedNoSalesContext => 2,
            self::GeneralContractorHasOrder => 3,
            self::ExecutingCompanyHasOrderNoCompetitionInfo => 4,
            self::ExecutingCompanyHasOrderInCompetition => 5,
            self::VerbalOrderCommitment => 6,
            self::WrittenOrderReceived => 7,
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::BudgetPriceIndication => 'slate',
            self::OfferCreatedNoSalesContext => 'zinc',
            self::GeneralContractorHasOrder => 'amber',
            self::ExecutingCompanyHasOrderNoCompetitionInfo => 'orange',
            self::ExecutingCompanyHasOrderInCompetition => 'blue',
            self::VerbalOrderCommitment => 'violet',
            self::WrittenOrderReceived => 'green',
        };
    }

    /**
     * @return array<int, array<string, int|string>>
     */
    public static function options(): array
    {
        return array_map(
            fn (self $stage) => [
                'value' => $stage->value,
                'label' => $stage->label(),
                'percentage' => $stage->percentage(),
                'sort_order' => $stage->sortOrder(),
                'color' => $stage->color(),
            ],
            self::cases()
        );
    }
}
