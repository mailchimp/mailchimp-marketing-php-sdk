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

namespace Mailchimp\Lists\Types;

enum CreateSignupFormListsRequestStylesItemSelector: string
{
    case PageBackground = "page_background";
    case PageHeader = "page_header";
    case PageOuterWrapper = "page_outer_wrapper";
    case BodyBackground = "body_background";
    case BodyLinkStyle = "body_link_style";
    case FormsButtons = "forms_buttons";
    case FormsButtonsHovered = "forms_buttons_hovered";
    case FormsFieldLabel = "forms_field_label";
    case FormsFieldText = "forms_field_text";
    case FormsRequired = "forms_required";
    case FormsRequiredLegend = "forms_required_legend";
    case FormsHelpText = "forms_help_text";
    case FormsErrors = "forms_errors";
    case MonkeyRewardsBadge = "monkey_rewards_badge";
}
