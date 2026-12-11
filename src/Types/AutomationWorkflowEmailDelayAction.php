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

enum AutomationWorkflowEmailDelayAction: string
{
    case PreviousCampaignSent = "previous_campaign_sent";
    case PreviousCampaignOpened = "previous_campaign_opened";
    case PreviousCampaignNotOpened = "previous_campaign_not_opened";
    case PreviousCampaignClickedAny = "previous_campaign_clicked_any";
    case PreviousCampaignNotClickedAny = "previous_campaign_not_clicked_any";
    case PreviousCampaignSpecificClicked = "previous_campaign_specific_clicked";
    case EcommBoughtAny = "ecomm_bought_any";
    case EcommBoughtProduct = "ecomm_bought_product";
    case EcommBoughtCategory = "ecomm_bought_category";
    case EcommNotBoughtAny = "ecomm_not_bought_any";
    case EcommAbandonedCart = "ecomm_abandoned_cart";
    case CampaignSent = "campaign_sent";
    case OpenedEmail = "opened_email";
    case NotOpenedEmail = "not_opened_email";
    case ClickedEmail = "clicked_email";
    case NotClickedEmail = "not_clicked_email";
    case CampaignSpecificClicked = "campaign_specific_clicked";
    case Manual = "manual";
    case Signup = "signup";
    case MergeChanged = "merge_changed";
    case GroupAdd = "group_add";
    case GroupRemove = "group_remove";
    case MandrillSent = "mandrill_sent";
    case MandrillOpened = "mandrill_opened";
    case MandrillClicked = "mandrill_clicked";
    case MandrillAny = "mandrill_any";
    case Api = "api";
    case Goal = "goal";
    case Annual = "annual";
    case Birthday = "birthday";
    case Date = "date";
    case DateAdded = "date_added";
    case TagAdd = "tag_add";
}
