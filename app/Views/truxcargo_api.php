<style>
    ol{margin:0 0 1.5em;
  padding:0;
  counter-reset:item;}
    ol li{margin-bottom: 14px;
    padding: 0 0 0 24px;
  text-indent:-21px;
  list-style-type:none;
  counter-increment:item;
}
ol>li:before {
  display:inline-block;
  width:1.5em;
  padding-right:0.5em;
  font-weight:bold;
  text-align:right;
  content:counter(item) ".";
}
.table-bordered td{padding: 9px;
    border-color: #000;}
ol li ul li{list-style: lower-roman;
    text-indent: 0;
    padding: 0 0 0 8px;}
</style> 
<div class="content-inner hlo container-fluid pb-0" id="page_layout">           
        <div class="card mt-5">
            <div class="card-body">
                <div class="col-lg-12">  
                    <h4 class="text-center card-title mb-3 text-bold">API Integration Document</h4>
                    <h3>Introduction </h3>
                    <p>Welcome to the <b>TRUXCARGO NETWORK</b> - API developer hub. You'll find comprehensive guides and documentation to help you start working with TRUXCARGO API as quickly as possible, as well as support if you get stuck.
                        The Truxcargo B2B API is organized around REST. Our API has predictable, resource-oriented URLs, and uses HTTP response codes to indicate API errors. We support cross-origin resource sharing, allowing you to interact securely with our API from a client-side web application</p>
                    <div class="table-responsive border rounded">
                       <table class="table">
                        <tbody><tr style="text-align: left;background-color: #4b49ac;color: white;font-size:15px;">
                                <th width="25%"><b>Business Terminology</b></th>
                                <th><b>System Concepts</b></th>
                            </tr>
                            <tr>
                                <td>lrnum</td>
                                <td>LR Number (Shipment Identifier)</td>
                            </tr>
                            <tr>
                                <td>Waybills</td>
                                <td>Set of waybill number first one is master waybill</td>
                            </tr>
                            <tr>
                                <td>Order ID</td>
                                <td>Associated ID with every shipment, which ideally should be unique</td>
                            </tr>
                            <tr>
                                <td>Key</td>
                                <td>Only Authentication Parameter which will access all the APIs</td>
                            </tr>
                            <tr>
                                <td>Warehouse</td>
                                <td>Warehouse location from where actual shipments or orders will be picked.</td>
                            </tr>
                            <tr>
                                <td>Services Types</td>
                                <td><strong>Prepaid, COD, To-Pay and Franchise-ToPay shipments</strong>: Picking up products from client warehouses and delivering them to end customer or back to the origin.   </td>
                            </tr> 
                        </tbody>
                    </table>
                    </div>    
                    <hr>
                    <h3>Package Lifecycle</h3>
                    <p>Any package travels to end customer with the involvement of client and Truxcargo. For Truxcargo  is a term used to describe the movement of goods from a transportation hub to a final destination in the home and from consignee's address to client warehouse location.</p>
                    <p>As soon an order gets placed by customer or end client, softdata receives at business end of client(in website/or any other interface by which customer creates order), which needs to be pushed to Truxcargo system to create the same order for us.</p>
                    
                    <p>To successfully place genuine order,it is mandate to identify first that the pincode is servicable by us or not, only then order should get created at our Truxcargo system which is identified by waybill which is a unique number that is assigned to every order.</p>
                    <p>Later stage involves the generation of packing slip that should hold bar code for us to scan the shipment, and informing Truxcargo for the pickup of the shipment.</p>
                    <p>   Once shipment starts its journey,it can be tracked with the different scans and status at different stages.This is basically a simple forward flow where the shipment travels from client warehouse to end customer.</p>
                    <img src="<?= base_url('assets/images/b2b_flow.jpg');?>">
                    <h4 class="mt-4 mb-3">Different Status and Scans For Every Package Life Cycle</h4>
                    <h5><b>New Status Types in system:</b></h5>
                   <table class="table-responsive table table-striped" >
                        <tbody><tr style="text-align: left;background-color: #4b49ac;color: white;font-size:15px;">
                                <th width="25%"><b>Status</b></th>
                                <th ><b>Description</b></th>
                            </tr>
                            <tr>
                                <td><b>Manifested</b></td>
                                <td>When shipment’s soft data is API pushed/manually uploaded to HQ from client’s system</td>
                            </tr>
                            <tr>
                                <td><b>Not Picked</b></td>
                                <td>When Shipment is not physically Picked up from Client's Warehouse</td>
                            </tr>
                            <tr>
                                <td><b>In­ Transit</b></td>
                                <td>When a Shipment is in transit to its DC after physical pick up</td>
                            </tr>
                            <tr>
                                <td><b>Pending</b></td>
                                <td>When a shipment has reached DC but not yet dispatched for delivery</td>
                            </tr>
                            <tr>
                                <td><b>Out For Delivery</b></td>
                                <td>When a shipment is dispatched for delivery to end customer</td>
                            </tr> 
                            <tr>
                                <td><b>Delivered</b></td>
                                <td>When a shipment is accepted by the end customer</td>
                            </tr>
                            <tr>
                                <td><b>RTO</b></td>
                                <td>When a shipment is returned to Origin</td>
                            </tr>
                        </tbody>
                    </table>
                    
                    <hr>
                    
                    <h3 class="mt-4">Pre-Requisites For Integration</h3>
                    <p>To get your integration starts, there are few must to have checkpoints that should be completed which are as follows</p>
                    <p>**Client Account Information** Please contact your BD/CS relation manager in Truxcargo who is handling your account from business side for this. They will provide you the UserId and <b>API Key</b>(which is unique for each account to access the API URLs, it is 08-16 long in the string format)</p>
                    <h4 class="mt-4">REQUEST HEADERS</h4>
                    <p><b>Accept:</b> application/json<br><b>Content-Type:</b> application/json<p>
                    <hr>
                    <h3 class="mt-4">Steps Of Integration</h3>
                    <p>As per the business needs depending upon the scale and automation which one wants to achieve, classification among APIs are being done,i.e. Must To Have and Can Have</p>
                    
                    <h4 class="mt-4"><a href="#pincode">1. Check the pin-code serviceability</a></h4>
                    <p>API to check whether the pincode for delivery address is serviceable or not.</p>
                    
                    <h4 class="mt-4"><a href="#warehouse">2. Warehouses locations</a></h4>
                    <p>Pickup location are required to be created from where pickup has to be done. One time pickup location can also be created through Warehouse creation API.</p>
                    
                    <h4 class="mt-4"><a href="#order">3. Order creation</a></h4>
                    <p>The soft data of the shipment needs to be pushed to Truxcargo system via Order Creation API. While manifesting the order, waybill can be given in response. </p>
                    
                    <h4 class="mt-4"><a href="#label">4. Shipping label</a></h4>
                    <p>The packing slip api provides all information required to be on the shipment packing slip and a client can design it as per the requirement.</p>
                    
                    <h4 class="mt-4"><a href="#pickup">5. Create Pickup Request API</a></h4>
                    <p>Once the order has been created, pickup request to pick the shipment will be done through this API.</p>
                    
                    <h4 class="mt-4"><a href="#track">6. Track Shipment</a></h4>
                    <p>Order created in the system can be tracked via tracking API. Waybill will be the required input for this API.</p>
                    
                    <h4 class="mt-4"><a href="#cancel">7. Cancel the order</a></h4>
                    <p>You can use cancellation API, but you have to make sure that the order is in right state in order to be cancelled.</p>
                    
                    <hr>
                    <h3 class="mt-4 mb-3">Best practices for developer support</h3>
                    <p>1. Understand the REST URL call whether one is GET or POST</p>
                    <p>2. In every POST URL, authorization key needs to be passed which is (api-key) i.e., if API Key is 787yguhbhb7755667. </p>
                    <p>3. Complete testing should be done before moving into production</p>
                    <p>4. All production REST URLs are similar to TEST URL</p>
                    <p>5. For all operational queries,drop mail to support@truxcargo.com</p>
                    <p>6. For all technical queries, drop mail to kavita.sharma@truxcargo.com</p>
                    
                    <hr>
                    <div id="pincode" class="apidiv">
                    <h3 class="mt-4 mb-3">Pin-code Serviceability API</h3>
                    <p>The Pincode Serviceability API is used to validates whether the specific pincodes are serviceable or not.</p>
                    <h4>API URL: </h4>
                    <p class="url">https://b2b.truxcargo.com/api/truxcargo/pincode</p>
                    
                    <div class="test-code">
                        <div class="row">
                            <div class="col-lg-7 p-0">
                                <div class="code-header">Sample for Pincode serviceablity</div>
                                <div class="code-body">
                                    <pre>{
"key":"test/production key",
"pincode":"110033"
}</pre>
                                </div>
                            </div>
                            <div class="col-lg-5 p-0">
                                <div class="code-header1">Success Response</div>
                                <div class="code-response">
                                    <pre>{
    "status": true,
    "data": {
        "pincode": "110033",
        "city": "Delhi",
        "state": "Delhi",
        "center": "DELHI LARGE",
        "pickup": "Yes",
        "oda": "FALSE"
    }
}</pre>
                                </div>
                            </div>
                        </div>
                    </div>
                       <hr>
                    </div>
                    <div id="warehouse" class="apidiv">
                    <h3 class="mt-4 mb-3"> Warehouse Creation API</h3>
                    <p>Our system treats every pickup location from where order needs to be picked up as a warehouse, and hence before creating an order, the client warehouse needs to be created in our system.</p>
                    <p>Successful response of the API returns the details which have been passed in the fields of the payload in the API along with the success message in JSON format</p>
                    
                     <h4>API URL: </h4>
                    <p class="url">https://b2b.truxcargo.com/api/truxcargo/warehouse</p>
                    <div class="test-code">
                        <div class="row">
                            <div class="col-lg-7 p-0">
                                <div class="code-header">Sample for warehouse creation</div>
                                <div class="code-body">
                                    <pre>{
"key":"test/production key",
"name":"client name",
"phone":"phone no",
"city":"Delhi",
"state":"Delhi",
"pincode":"110033",
"warehouse":"warehouse name",
"address":"full address"
}</pre>
                                </div>
                            </div>
                            <div class="col-lg-5 p-0">
                                <div class="code-header1">Success Response</div>
                                <div class="code-response">
                                    <pre>{
    "status": true,
    "message": "Successfully Add Warehouse.",
    "data": {
        "pin_code": "110033",
        "city": "Delhi",
        "state": "Delhi",
        "address_details": {
            "address": "full address",
            "contact_person": "client name",
            "phone_number": "phone no"
        },
        "same_as_fwd_add": true,
        "warehouse": "warehouse name"
    }
}</pre>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                     <hr>
                     </div>
                    <div id="order" class="apidiv">
                    <h3 class="mt-4 mb-3"> Order Creation API</h3>
                    <p>Every time an order is created a unique lrnum is dynamically assigned to it. Order creation required all the important details of products like ,seller details, warehouse details, quality checks, consignee name, phone and address and other important information.
                        <br> **E-waybill**: As per government guidelines, if the total shipment cost exceeds 50,000, then there is requirement of e-waybill, which needs to be passed from the client end.This is a mandatory field required at the time of order creation (if the shipment cost exceeds 50,000 INR)</p>
                    <h4 class="mt-4 mb-3"><b>Important Points which needs to be considered while order creation</b></h4>
                    <ol>
                        <li>Order ID should be unique for every new order manifested in our system ideally.</li>
                        <li>Payment_mode will be COD, Prepaid, To-Pay or Franchise-ToPay when the order is created</li>
                        <li>Pickup location to be passed in the API needs to be exactly the same as the name of the warehouse registered. The name is also case sensitive. An error is thrown to indicate any differences in the name of the pickup location.</li>
                        <li>Also, our system does not accept special characters in the REST API,<br>Characters: &, #, %, ; ,\</li>
                        <li>Mandatory Fields: Pin, phone and address are the mandatory keys to be passed in all shipment flows.</li>
                    </ol>
                    <h4>API URL: </h4>
                    <p class="url">https://b2b.truxcargo.com/api/truxcargo/order</p>
                    <div class="test-code">
                        <div class="row">
                            <div class="col-lg-7 p-0">
                                <div class="code-header">Sample for order creation</div>
                                <div class="code-body">
                                    <pre>{
"key": "test/production key",
"warehouse":"warehouse name",
"mode":"Prepaid", <small>// Prepaid/CoD/To-Pay/Franchise-ToPay</small>
"amount":0,
"profit":"", <small>// in case of franchise topay</small>
"description":"box",
"weight":"12",  <small>// in kg</small>
"order_id":["order12"],
"qty" : ["2"],
"count": ["1","1"],
"length": ["20","12"], <small>// dimension in cm</small>
"width": ["13","22"],
"height": ["14","32"],
"ewaybill": [""],  <small>// if invoice value>=50000</small>
"inv_value": ["1130"],
"inv": ["inv1"],
"seller_gst":"",
"consignee_gst" : "",
"insurance":"Yes/No",
"company":"company name",    <small>// Destination Details Below</small>
"name":"customer name",
"phone":"phone no",
"pincode":"pincode",
"address":"address details",
"city" :"city",
"state" :"state"
}</pre>
                                </div>
                            </div>
                            <div class="col-lg-5 p-0">
                                <div class="code-header1">Success Response</div>
                                <div class="code-response">
                                    <pre>{
    "status": true,
    "message": "Successfully Added Order",
    "data": {
         "lrnum": "202106048",
        "waybills": "3056378238,3056378239,3056378240"
    }
}</pre>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                    
                     <hr>
                     </div>
                    <div id="label" class="apidiv">
                    <h3 class="mt-4 mb-3">Shipping Label Creation API</h3>
                    <p>Shipping Label API provide you auto generate label, as same shipping label can be fetched directly from the panel.</p>
                     
                    <h4 class="mt-3">API URL: </h4>
                    <p class="url">https://b2b.truxcargo.com/api/truxcargo/label</p>
                    <div class="test-code">
                        <div class="row">
                            <div class="col-lg-7 p-0">
                                <div class="code-header">Sample for shipping label</div>
                                <div class="code-body">
                                    <pre>{
"key":"test/production key",
"lrnum":"202106043"
} </pre>
                                </div>
                            </div>
                            <div class="col-lg-5 p-0">
                                <div class="code-header1">Success Response</div>
                                <div class="code-response">
                                    <pre>{
    "status": true,
    "data": [
        "data:image/png;base64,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",
        "data:image/png;base64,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",
        "data:image/png;base64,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",
        "data:image/png;base64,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"
    ]
}</pre>
                                </div>
                            </div>
                        </div>
                    </div>
                     <hr>
                     </div>
                    <div id="pickup" class="apidiv">
                    <h3 class="mt-4 mb-3">Pickup Request Creation API</h3>
                    <p>In order to inform our system for the order to be picked up from the warehouse, pickup request creation API facilitates creation of a pickup request in our system to further collect the shipments.</p>
                    <p>It takes the four inputs, i.e., pickup time, date, warehouse name, and the quantity and return pickup_id in a successful response.</p>
                     
                    <h4 class="mt-3">API URL: </h4>
                    <p class="url">https://b2b.truxcargo.com/api/truxcargo/pickup</p>
                    <div class="test-code">
                        <div class="row">
                            <div class="col-lg-7 p-0">
                                <div class="code-header">Sample for shipping label</div>
                                <div class="code-body">
                                    <pre>{
"key":"test/production key",
"warehouse":"xxxxxxxxxxx", <small>//  warehouse / pick up location in the system</small>
"package_count":1,
"pickup_date" : "2021-01-25",
"pickup_time" : "18:30:00"
} </pre>
                                </div>
                            </div>
                            <div class="col-lg-5 p-0">
                                <div class="code-header1">Success Response</div>
                                <div class="code-response">
                                    <pre>{
    "status": true,
    "message": "Successfully Add Pickup Request",
    "data": {
        "package_count": 1,
        "pickup_date": "2022-02-25",
        "pickup_time": "18:30:00",
        "pickup_location": "warehouse name",
        "pickup_id": "059793",
        "incoming_center_name": "DELHI LARGE",
        "status": "Open",
        "date": "2022-02-22 12:26:31"
    }
}</pre>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>
                    </div>
                    <div id="track" class="apidiv">
                    <h3 class="mt-4 mb-3">Order Tracking API</h3>
                    <p>Package tracking API retrieves the package details and the current status of the package.</p>
                     <h4>API URL: </h4>
                    <p class="url">https://b2b.truxcargo.com/api/truxcargo/tracking</p>
                     
                    <div class="test-code">
                        <div class="row">
                            <div class="col-lg-7 p-0">
                                <div class="code-header">Sample for tracking</div>
                                <div class="code-body">
                                    <pre>{
"key":"test/production key",
"lrnum":"lrnum no."
}
                                    </pre>
                                </div>
                            </div>
                            <div class="col-lg-5 p-0">
                                <div class="code-header1">Success Response</div>
                                <div class="code-response">
                                    <pre>{
    "status": true,
    "data": {
        "shipment": {
            "lrnum": "202106043",
            "master_waybill": "3056378221",
            "order_id": "H1",
            "OrderType": "Prepaid",
            "codAmt": "0",
            "manifestDate": "2021-09-08 11:51:46",
            "pickupDate": "",
            "status": "Manifested",
            "remark": "",
            "statusDate": "",
            "deliveredDate": null,
            "scaninfo": [
                {
                    "status": "Manifested",
                    "location": "Delhi",
                    "remark": "Shipment Manifested",
                    "date": "Sep 08, 2021 11:51 AM"
                }
            ],
            "Consignee": {
                "Name": "Observation Home",
                "Telephone": "9034671709",
                "Address": "Observation Home, near ADR Centre, ",
                "City": "Rajpura",
                "State": "Punjab",
                "Pincode": "134003"
            },
            "Pickup": {
                "Warehouse": "Trux Cargo HQ",
                "Name": "Gaurav Sharma",
                "Address": "12TH floor GD-ITL tower NSP",
                "City": "Delhi",
                "State": "Delhi",
                "Pincode": "110034"
            }
        }
    }
}</pre>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                     <hr>
                     </div>
                    <div id="cancel" class="apidiv">
                    <h3 class="mt-4 mb-3">Cancel Order API</h3>
                    <p>Cancel Order API facilitates cancellation of an existing shipment. It comes under advance API integration, as order can be cancelled from Panel as well.</p>
                    <h4 class="red bold">Allowed statuses to cancel a package</h4>
                    <p class="bold">Manifested</p>
                    <h4 class="mt-3">API URL: </h4>
                    <p class="url">https://b2b.truxcargo.com/api/truxcargo/cancel</p>
                    <div class="test-code">
                        <div class="row">
                            <div class="col-lg-7 p-0">
                                <div class="code-header">Sample for cancellation</div>
                                <div class="code-body">
                                    <pre>{
"key":"test/production key",
"lrnum":"202106043"
} </pre>
                                </div>
                            </div>
                            <div class="col-lg-5 p-0">
                                <div class="code-header1">Success Response</div>
                                <div class="code-response">
                                    <pre>{
    "status": true,
    "message": "shipment 202106043 will be cancel soon"
}</pre>
                                </div>
                            </div>
                        </div>
                    </div>
                       
                     <hr>
                    </div>
                   
                </div>  
            </div>  
        </div>  
    </div> 