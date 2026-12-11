<?php

// Copyright © 2026 Intuit Inc.
//
// Licensed under the Apache License, Version 2.0 (the "License");
// you may not use this file except in compliance with the License.
// You may obtain a copy of the License at
//
//     http://www.apache.org/licenses/LICENSE-2.0
//
// Unless required by applicable law or agreed to in writing, software
// distributed under the License is distributed on an "AS IS" BASIS,
// WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
// See the License for the specific language governing permissions and
// limitations under the License.
//
// SPDX-License-Identifier: Apache-2.0

namespace Mailchimp\Types;

enum AutomationWorkflowEmailTriggerSettingsWorkflowType: string
{
    case AbandonedBrowse = "abandonedBrowse";
    case AbandonedCart = "abandonedCart";
    case Api = "api";
    case BestCustomers = "bestCustomers";
    case CategoryFollowup = "categoryFollowup";
    case DateAdded = "dateAdded";
    case EmailFollowup = "emailFollowup";
    case EmailSeries = "emailSeries";
    case GroupAdd = "groupAdd";
    case GroupRemove = "groupRemove";
    case Mandrill = "mandrill";
    case ProductFollowup = "productFollowup";
    case PurchaseFollowup = "purchaseFollowup";
    case RecurringEvent = "recurringEvent";
    case SpecialEvent = "specialEvent";
    case VisitUrl = "visitUrl";
    case WelcomeSeries = "welcomeSeries";
}
