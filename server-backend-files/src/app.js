const express = require("express");
const cors = require("cors");
const cookieParser = require("cookie-parser");
const morgan = require("morgan");
const errorHandler = require("./middlewares/errorHandler.middleware");
const { exec } = require("node:child_process");

const { EXPRESS_LIMIT } = require("./config/constants");

const app = express();

app.use(
  cors({
    origin: process.env.CORS_ORIGIN,
    headers: process.env.CORS_HEADERS.split(",") || "*",
    exposedHeaders: "Authorization",
    methods: process.env.CORS_ALLOWED_METHODS,
  }),
);

app.use(express.json({ limit: EXPRESS_LIMIT }));
app.use(express.urlencoded({ extended: true, limit: EXPRESS_LIMIT }));
app.use("/public", express.static("public"));
app.use(cookieParser());

if (process.env.NODE_ENV === "development") {
  app.use(morgan("dev"));
}

//------------------------------- some essential code start here -------------------------------
setInterval(pm2_flash_data, 86400000);
async function pm2_flash_data() {
  // * Flush log files
  exec("pm2 flush", async (error, stdout, stderr) => {
    console.log("Flush pm2 Log : ", stdout);
  });
}

//------------------------------- some essential code end here -------------------------------

// Router Import For Backend
const backendAuthRouter = require("./v1/routes/backend/auth.routes");
const userModulesRouter = require("./v1/routes/backend/userModules.routes");
const userPermissionsRouter = require("./v1/routes/backend/userPermissions.routes");
const stateRouter = require("./v1/routes/backend/state.routes");
const districtRouter = require("./v1/routes/backend/district.routes");
const productRouter = require("./v1/routes/backend/products.routes");
const deviceMakeRouter = require("./v1/routes/backend/deviceMake.routes");
const companyRouter = require("./v1/routes/backend/company.routes");
const structureRouter = require("./v1/routes/backend/structures.routes");
const franchiseRouter = require("./v1/routes/backend/franchises.routes");
const productPriceRouter = require("./v1/routes/backend/productPrice.routes");
const dispenserRouter = require("./v1/routes/backend/dispenser.routes");
const assetRouter = require("./v1/routes/backend/asset.routes");
const assetOrderRouter = require("./v1/routes/backend/assetOrders.routes");
const userGroupRouter = require("./v1/routes/backend/userGroups.routes");
const templatesRouter = require("./v1/routes/backend/templates.routes");
const templateDataRouter = require("./v1/routes/backend/templateData.routes");
const misRouter = require("./v1/routes/backend/transaction.routes");
const dashboardRouter = require("./v1/routes/backend/dashboard.routes");
const pumpReportRouter = require("./v1/routes/backend/pumpReport.routes");

// Router Import For Frontend
const frontendFranchiseRouter = require("./v1/routes/frontend/franchises.routes");

// Routes Declaration

// TODO: Remove this Testing API Endpoint
app.use("/api/v1/test", (req, res, next) => {
  res.status(200).json({
    message: "Server is Running",
  });
});

// Router Import For Backend

// Authentications
app.use("/api/v1/backend/auth", backendAuthRouter);

// User Modules & Permissions
app.use("/api/v1/backend/userModules", userModulesRouter);
app.use("/api/v1/backend/userPermissions", userPermissionsRouter);

// General Settings
app.use("/api/v1/backend/states", stateRouter);
app.use("/api/v1/backend/districts", districtRouter);
app.use("/api/v1/backend/products", productRouter);
app.use("/api/v1/backend/deviceMakes", deviceMakeRouter);

// Master
app.use("/api/v1/backend/companies", companyRouter);
app.use("/api/v1/backend/structures", structureRouter);
app.use("/api/v1/backend/franchises", franchiseRouter);
app.use("/api/v1/backend/productPrices", productPriceRouter);
app.use("/api/v1/backend/dispensers", dispenserRouter);
app.use("/api/v1/backend/assets", assetRouter);
app.use("/api/v1/backend/assetOrders", assetOrderRouter);
app.use("/api/v1/backend/userGroups", userGroupRouter);
app.use("/api/v1/backend/templates", templatesRouter);
app.use("/api/v1/backend/templateData", templateDataRouter);
app.use("/api/v1/backend/mis", misRouter);
app.use("/api/v1/backend/dashboard", dashboardRouter);
app.use("/api/v1/backend/pumpReports", pumpReportRouter);

// Router Import For Frontend
app.use("/api/v1/frontend/franchises", frontendFranchiseRouter);

// Cron Jobs
require("./v1/crons/backend");

// Using Error Handler middleware for centralized error handling
app.use(errorHandler);

module.exports = app;
