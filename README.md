# Google Cloud Project Structure Guidance

In Google Cloud, a "project" is a top-level container for resources such as GKE clusters, VMs, and storage. Here are some best practices for organizing your workloads:

- **A project is not the same as a Kubernetes namespace or application.**
- Projects are used for billing, permissions, and resource isolation at the cloud level.
- You can have multiple GKE clusters, applications, and storage volumes within a single Google Cloud project.

**Best practices:**
- Use one Google Cloud project for a group of related applications, environments, or teams that share billing and access policies.
- For strict isolation (e.g., different business units, environments like prod vs. dev, or separate billing), use separate projects.
- Within a project, use Kubernetes namespaces to isolate different applications or environments.

**Summary:**
You do not need a separate Google Cloud project for each web application. Use one project for a group of related workloads, and use namespaces and labels in Kubernetes for finer-grained organization.

---------------------------------------------
# Connecting kubectl to your GKE Cluster

Follow these steps to configure kubectl to manage your GKE cluster:

1. **Install Google Cloud SDK**
	- Download and install from: https://cloud.google.com/sdk/docs/install

2. **Authenticate with Google Cloud**
	```sh
	gcloud auth login
	```
	- This opens a browser for you to log in with your Google account.

3. **Set your project and compute zone/region**
	```sh
	gcloud config set project YOUR_PROJECT_ID
	gcloud config set compute/zone YOUR_COMPUTE_ZONE
	# Example: gcloud config set compute/zone us-central1-a
	```

4. **Get cluster credentials for kubectl**
	```sh
	gcloud container clusters get-credentials CLUSTER_NAME
	# Example: gcloud container clusters get-credentials my-gke-cluster
	```
	- This command updates your kubeconfig file so kubectl can talk to your GKE cluster.

5. **Test your connection**
	```sh
	kubectl get nodes
	```
	- You should see a list of your cluster’s nodes.
