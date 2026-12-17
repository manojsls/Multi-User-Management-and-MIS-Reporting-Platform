// Success 200 response message
exports.success = { 
    code: 200, 
    message: {
        default: "Success",
        login_success: "User logged in successfully",
        token_refresh: "Access Token Refreshed",
        logout_success: "User logged out",
        password_changed: "Password changed",
        fetch_user_data: "Current User fetched successfully!!",
        found: "Found!!",
        created: "Created successfully!!",
        updated: "Updated successfully!!",
        removed: "Removed successfully!!",
        print_success: "Print request send successfully",
    }
};


// Created 201 response message 
exports.created = { 
    code: 201, 
    message: {
        default: "Created successfully!!",
        company_created: "Company Created successfully!!",
    }
};


// Accepted 201 response message 
exports.accepted = { 
    code: 202, 
    message: {
        default: "Accepted"
    }
};


// No Content 204  response message 
exports.noContent = { 
    code: 204, 
    message: {
        default: "No Content"
    }
};




// Bad Request 400 response message 
exports.badRequest = { 
    code: 400, 
    message: {
        default: "Bad Request"
    }
};


// Unauthorized 401 response message 
exports.unauthorized = { 
    code: 401, 
    message: {
        default: "Unauthorized",
        unauthorized_request: "Unauthorized request!!",
        invalid_access_token: "Invalid Access Token!!",
        token_expired: "Token Expired",
        invalid_user_credentials: "Invalid user credentials",
        invalid_refresh_token: "Invalid refresh token",
        refresh_token_used_expired: "Refresh Token is Expired or used",
        invalid_franchise_id: "Invalid franchise Id",
    }
};


// Payment Required 402 response message 
exports.paymentRequired = { 
    code: 402, 
    message: {
        default: "Payment Required"
    }
};


// Forbidden 403 response message 
exports.forbidden = { 
    code: 403, 
    message: {
        default: "Forbidden"
    }
};


// Not Found 404 response message 
exports.notFound = { 
    code: 404, 
    message: {
        default: "Not Found",
        user_not_exit: "User does not exist!",
        company_not_found: "Company Not Found!!",
        transaction_not_found: "Transaction Not Found!!"
    }
};


// Method not Allowed 405 response message 
exports.methodNotAllowed = { 
    code: 405, 
    message: {
        default: "Method not Allowed"
    } 
};


// Request Timeout Allowed 408 response message 
exports.requestTimeout = { 
    code: 408, 
    message: {
        default: "Request Timeout"
    } 
};

// Conflict 409 response message
exports.conflict = {
    code: 409,
    message: {
        default: "Conflict",
        user_exists_email: "User already exists with this email",
        product_exists: "Product Already exists with this shortName",
        dsm_email_exists: "Dsm email Already exists with this credentials",
        dsm_phone_exists: "Dsm phone Already exists with this credentials",
        operator_email_exists: "Operator email Already exists with this credentials",
        operator_phone_exists: "Operator phone Already exists with this credentials",
        asset_exists: "Asset No. Already exists with this credentials",
        asset_tag_exists: "This Tag Id Already exists with another Asset",
        asset_and_tag_exists: "Asset No. or Tag Id added with another details ",
        image_error: "Error !! Image not deleted",
        template_exist: "Error !! Template exist",
        template_not_exist: "Error !! Template not exist",
        field_order_exists: "Error !! field order already exists",
        field_populateon_exists: "Error !! populate On already exists",
        field_dispname_exists: "Error !! field display name already exists",
        field_name_exists: "Error !! field name already exists",
        temp_name_exists: "Error !! Template type name already exists",
        temp_order_exists: "Error !! Template type order already exists",
    }
};


// Unprocessable Entity 422 response message 
exports.unprocessableEntity = { 
    code: 422, 
    message: {
        default: "Unprocessable Entity",
        variable_missing: "Invalid data was sent",
        invalid_old_password: "Invalid old Password"
    }
};


// Too Many Requests 429 response message 
exports.tooManyRequests = { 
    code: 429, 
    message: {
        default: "Too Many Requests"
    }
};




// Internal Server Error 500 response message 
exports.internalServerError = { 
    code: 500, 
    message: {
        default: "Internal Server Error",
        server_error: "Something went wrong while generating Access/Refresh token",
        create_error: "Something went worng while creating ",
        update_error: "Something went worng while updating ",
    }
};


// Not Implemented 501 response message 
exports.notImplemented = { 
    code: 501, 
    message: {
        default: "Not Implemented" 
    }
};


// Bad Gateway 502 response message 
exports.badGateway = { 
    code: 502, 
    message: {
        default: "Bad Gateway"
    }
};


// Service Unavailable 503 response message 
exports.serviceUnavailable = { 
    code: 503, 
    message: {
        default: "Service Unavailable"
    }
};


// Gateway Timeout 504 response message 
exports.gatewayTimeout = { 
    code: 504, 
    message: {
        default: "Gateway Timeout"
    }
};